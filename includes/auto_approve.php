<?php
// includes/auto_approve.php
// متطلبات: اتصال $conn (mysqli) مُعرف قبل الاستدعاء

// حساب المسافة بين نقطتين (بالكيلومتر) - دالة Haversine
function haversine_km($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // Earth radius in km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}

// تطبيع قيمة بين min و max إلى [0,1] (مع حماية من القسمة على صفر)
function normalize($value, $min, $max) {
    if ($max == $min) return 1.0;
    $v = ($value - $min) / ($max - $min);
    if ($v < 0) $v = 0;
    if ($v > 1) $v = 1;
    return $v;
}

// دالة لحساب score لكل طلب: أعلى درجة => أعلى score، وأقرب مسافة => أعلى score
// weights: وزن الدرجة ووزن المسافة (مثلاً w_grade=0.7, w_distance=0.3)
function compute_priority_score($grade, $distance_km, $grade_min, $grade_max, $dist_min, $dist_max, $w_grade = 0.7, $w_distance = 0.3) {
    // تطبيع الدرجات: افترض أن الدرجة الأعلى أفضل
    $norm_grade = normalize($grade, $grade_min, $grade_max); // 0..1
    // تطبيع المسافة: لأن الأقرب أفضل، نحولها إلى (1 - normalized_distance)
    $norm_dist = 1 - normalize($distance_km, $dist_min, $dist_max);
    // Score مركب
    return $w_grade * $norm_grade + $w_distance * $norm_dist;
}

/**
 * تنفيذ القبول التلقائي
 * @param mysqli $conn   اتصال قاعدة البيانات
 * @param int $slot_limit   عدد الطلبات المراد قبولها (مثال: قبول 10 طلبات أعلى score)
 * @param float $threshold  بدلًا من limit يمكن تمرير threshold لتقبل كل من لديه score >= threshold
 * @param array $weights    ['grade' => 0.7, 'distance' => 0.3]
 * @return array  معلومات موجزة عما تم قبوله
 */
function auto_approve_applications($conn, $slot_limit = null, $threshold = null, $weights = ['grade'=>0.7, 'distance'=>0.3]) {
    $result_info = [
        'accepted' => [],
        'skipped' => [],
        'errors' => []
    ];

    // 1) احصل على كافة الطلبات المعلقة مع الحقول المطلوبة
    $sql = "SELECT id, student_id, grade, distance_km, latitude, longitude FROM applications WHERE status = 'pending'";
    $res = $conn->query($sql);
    if (!$res) {
        $result_info['errors'][] = "DB error: " . $conn->error;
        return $result_info;
    }

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        // تأكد من وجود قيم افتراضية إن لم توجد مسافة
        $r['grade'] = isset($r['grade']) ? floatval($r['grade']) : 0;
        $r['distance_km'] = isset($r['distance_km']) ? floatval($r['distance_km']) : 9999;
        $rows[] = $r;
    }

    if (count($rows) === 0) return $result_info;

    // 2) احسب min/max للدرجات والمسافة لاستخدامها في التطبيع
    $grades = array_column($rows, 'grade');
    $dists = array_column($rows, 'distance_km');
    $grade_min = min($grades);
    $grade_max = max($grades);
    $dist_min = min($dists);
    $dist_max = max($dists);

    // 3) احسب الـscore لكل طلب
    foreach ($rows as &$r) {
        $r['score'] = compute_priority_score(
            $r['grade'],
            $r['distance_km'],
            $grade_min,
            $grade_max,
            $dist_min,
            $dist_max,
            $weights['grade'],
            $weights['distance']
        );
    }
    unset($r);

    // 4) فرّز الطلبات حسب score تنازليًا (الأعلى أولوية)
    usort($rows, function($a, $b){
        if ($a['score'] == $b['score']) return 0;
        return ($a['score'] > $b['score']) ? -1 : 1;
    });

    // 5) حدد من سيتم قبوله: إما حسب limit أو threshold
    $accepted_count = 0;
    foreach ($rows as $r) {
        $should_accept = false;
        if (!is_null($slot_limit) && $accepted_count < $slot_limit) {
            $should_accept = true;
        } elseif (!is_null($threshold) && $r['score'] >= $threshold) {
            $should_accept = true;
        }

        if ($should_accept) {
            // حدث حالة الطلب إلى 'accepted' وتأريخ القبول
            $stmt = $conn->prepare("UPDATE applications SET status = 'accepted', priority_score = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("di", $r['score'], $r['id']);
                if ($stmt->execute()) {
                    $result_info['accepted'][] = ['id' => $r['id'], 'student_id' => $r['student_id'], 'score' => $r['score']];
                    $accepted_count++;
                } else {
                    $result_info['errors'][] = "Failed to update id {$r['id']}: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $result_info['errors'][] = "Prepare failed for id {$r['id']}: " . $conn->error;
            }
        } else {
            $result_info['skipped'][] = ['id' => $r['id'], 'score' => $r['score']];
        }

        // إذا استخدمنا limit وتحققنا من الوصول له، أوقف
        if (!is_null($slot_limit) && $accepted_count >= $slot_limit) break;
    }

    return $result_info;
}
