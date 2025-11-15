
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المدينه</title>
    <link rel="stylesheet" href="webs_home/css/index.css">
   
    <script
src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"
integrity="sha512-CNgIRecGo7nphbeZ04Sc13ka07paqdeTu0WR1IM4kNcpmBAUSHSQX0FslNhTDadL4O5SAGapGt4FodqL8My0mA=="
crossorigin="anonymous"
referrerpolicy="no-referrer"
></script>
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
                     <a href="studentApplications.php">الصفحه الرئيسيه</a>
                 </li>
                 
             </ul>
            <div class="btn">
            </div><button onclick="window.location.href='index.php'">تسجيل الدخول</button>

              
         </nav>    
        </div>
     </header>
    <main>
    <form action="includes/handelquiry.php" method="post">
    <div class="enquiry order">
        <h2>الاستعلام عن قبول الطلب</h2>
        <h3>قم بادخال الرقم القومى المراد الاستعلام عنه لعام 2023-2024</h3>
       <div style="text-align: right;">
        <p class="error"></p>
        <label>الرقم القومى</label>
        <input type="text" id="national" name="National_id">
       </div>
       <input type="submit" name="submit" value="استعلام ">
       </form>
    </div>
       
   
    </main>
    <footer>
        <div class="logo">
            <img src="webs_home/imges/student.png" alt="">
            <h1>المدينه</h1>
        </div>
    </footer>
    <!-- <script>
        let options=document.querySelectorAll(".option");
        options.forEach(e=>{
            e.addEventListener("click",function(){
                window.location.href=`${e.getAttribute("id")}.html`;
            })
        })
    </script> -->
    <script src="webs_home/js/enquiry.js"></script>
    <script src="webs_home/js/navigat.js"></script>
</body>
</html>