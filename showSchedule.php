<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مواعيد التقدم للمدن الجامعية</title>
    <link rel="stylesheet" href="webs_home/css/index.css">
 
    <style>
    h2 {
        text-align: right;
    }

    table {
        width: 100%;
    }

    th {
      font-size: 1.5rem;
      color: white;
      background-color: black;
      padding: 15px;
    }

    td {
        text-align: center;
      font-size: 1.2rem;
     border: 1px solid;
     padding: 12px;
    }
</style>
</head>
<body>
<header>
        <div class="container">
         <div class="logo">
             <img src="webs_home/imges/student.png" alt="">
             <h1>المدينه</h1>
         </div>
         <nav>
             <ul>
                 <li>
                     <a href="showForm&formType.php"> تقديم طلب الالتحاق بالمدينة الجامعية</a>
                 </li>
                 <li>
                 <a href="index.php">تسجيل دخول الطلاب</a>
                </li>
                      <li>
                      <a href="query.php">الاستعلام عن القبول بالمدن الجامعية</a>
                          </li>
                      <li>
                      <a href="showGuidelines.php">إرشادات التقدم والإقرارات</a>
                     </li>
             </ul>
            <div class="btn">
            <button onclick="window.location.href='index.php'">
              تسجيل الدخول
            </button>            </div>
           
         </nav>    
        </div>
     </header>

        <main>
        <h2>مواعيد التقديم للمدينه الجامعيه</h2>
        <div>
            <h2>الطلاب الجدد</h2>
            <table>
                <thead>
                    <tr>
                        <th>الحروف</th>
                        <th>معاد التقديم</th>
                        <th>معاد الانتهاء</th>
                    </tr>
                </thead>
                <tbody id="tBody-new">
                    
                </tbody>
            </table>
        </div>
        <div>
            <h2>الطلاب القدامى</h2>
            <table>
                <thead>
                    <tr>
                        <th>الحروف</th>
                        <th>معاد التقديم</th>
                        <th>معاد الانتهاء</th>
                    </tr>
                </thead>
                <tbody id="tBody-old">
                    
                </tbody>
            </table>
        </div>
    </main>
    <footer>
        <div class="logo">
            <img src="webs_home/imges/student.png" alt="">
            <h1>المدينه</h1>
        </div>
    </footer>
    <script>
    async function getData(parent,link){
        let data = await fetch(link);
        let response = await data.json()
        response.map(e=>{
            let tr=document.createElement("tr")
            let letter = document.createElement("td")
            let strtDate = document.createElement("td")
            let endDate = document.createElement("td")

            letter.innerHTML=e['letter'];
            strtDate.innerHTML=e['start-date'];
            endDate.innerHTML=e['end-date'];

            tr.appendChild(letter)
            tr.appendChild(strtDate)
            tr.appendChild(endDate)
            parent.appendChild(tr)
        })
    }
    let tblBodyOld=document.querySelector("#tBody-old")
    let tblBodyNew=document.querySelector("#tBody-new")
        getData(tblBodyOld,"./webs_home/js/old-student-dates.json")
        getData(tblBodyNew,"./webs_home/js/new-student-dates.json")
    </script>
    <!-- <script src="webs_home/js/navigat.js"></script> -->
</body>
</html>