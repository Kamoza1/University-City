document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('absenceForm');

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const firstName = document.querySelector('input[name="first_name"]').value;
        const nationalId = document.querySelector('input[name="National_id"]').value;
        const buildingName = document.querySelector('input[name="Buldings_Num"]').value;
        const roomNumber = document.querySelector('input[name="room_num"]').value;
        const absenceDate = document.querySelector('input[name="attendence_date"]').value;
        const causeOfAbsence = document.querySelector('input[name="cause_of_absence"]').value;

        // التحقق من ملء الحقول المطلوبة
        if (!firstName || !nationalId || !buildingName || !roomNumber || !absenceDate) {
            alert('يرجى ملء جميع الحقول المطلوبة.');
            return;
        }

        // التحقق من الموقع قبل إرسال البيانات
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            if (isWithinUniversityCity(lat, lon)) {
                submitForm(firstName, nationalId, buildingName, roomNumber, absenceDate, causeOfAbsence);
            } else {
                alert('أنت خارج المدينة الجامعية.');
            }
        }, function(error) {
            console.error('حدثت مشكلة أثناء الحصول على الموقع:', error);
            alert('لا يمكن الحصول على موقعك. يرجى المحاولة مرة أخرى.');
        });
    });

    function isWithinUniversityCity(lat, lon) {
        // تحديد حدود المدينة الجامعية بإحداثيات الزوايا الشمالية الغربية والجنوبية الشرقية
        const universityCityNorthWestLat = 37.7833;
        const universityCityNorthWestLon = -122.4667;
        const universityCitySouthEastLat = 37.7486;
        const universityCitySouthEastLon = -122.4331;

        // التحقق مما إذا كانت الإحداثيات داخل نطاق المدينة الجامعية
        return (lat >= universityCitySouthEastLat && lat <= universityCityNorthWestLat &&
                lon >= universityCityNorthWestLon && lon <= universityCitySouthEastLon);
    }

    function submitForm(firstName, nationalId, buildingName, roomNumber, absenceDate, causeOfAbsence) {
        const formData = new FormData();
        formData.append('first_name', firstName);
        formData.append('National_id', nationalId);
        formData.append('Buldings_Num', buildingName);
        formData.append('room_num', roomNumber);
        formData.append('attendence_date', absenceDate);
        formData.append('cause_of_absence', causeOfAbsence);

        fetch('includes/recordabscence.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('حدثت مشكلة أثناء إرسال البيانات.');
            }
            return response.text();
        })
        .then(data => {
            alert(data); // رسالة نجاح أو فشل من الخادم
        })
        .catch(error => {
            console.error('حدثت مشكلة أثناء عملية الإرسال:', error);
            alert('حدثت مشكلة أثناء إرسال البيانات. يرجى المحاولة مرة أخرى.');
        });
    }
});
