let options=document.querySelectorAll(".option");
options.forEach(e=>{
    e.addEventListener("click",function(){
        window.location.href=`${e.getAttribute("id")}.html`;
    })
})