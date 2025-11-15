let inputs =document.querySelectorAll("input")
let btn=document.querySelector(".send")
let errorMsg=document.querySelector(".error")

const egyptianPhoneNumberRegex = /^\+20\s\d{2}\s\d{3}\s\d{4}$/;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function emptyInputCheck(inpt){
    return !inpt || inpt.trim() === ''? true:false; 
 }

function addRedBorder(item){
    return item.style.borderBottom='red solid 1px';
}

function displayErrorMsg(msg){
   errorMsg.innerHTML=msg;
   errorMsg.style.color='red'
   errorMsg.style.fontSize='12px'
   errorMsg.style.margin='0'
}

function deletError(item){
    item.style.borderBottom='1px solid black';
    errorMsg.innerHTML=''
}  

btn.addEventListener('click',function(e){
    e.preventDefault()
           if(emptyInputCheck(document.getElementById("name").value)){
            addRedBorder(document.getElementById("name"))
            displayErrorMsg("student name required")
           }else if(emptyInputCheck(document.getElementById("national").value)){
                 deletError(document.getElementById("name"))
                addRedBorder(document.getElementById('national'))
                displayErrorMsg("please national number required")
           }else  if(document.getElementById("national").value.trim().length>14||document.getElementById("national").value.trim().length<14){
            displayErrorMsg("please national number must be 14 digits")
        }else if(emptyInputCheck(document.getElementById("phone").value)){
            deletError(document.getElementById("national"))
            addRedBorder(document.getElementById("phone"))
            displayErrorMsg("please fill the phone number field")
        }else if(!egyptianPhoneNumberRegex.test(document.getElementById("phone").value)){
            displayErrorMsg("wrong phone number format +20 12 111 7777")
        }else if(emptyInputCheck(document.getElementById("Faculty").value)){
            deletError(document.getElementById("phone"))
            addRedBorder(document.getElementById("Faculty"))
            displayErrorMsg("please fill faculty field")
        }else if(emptyInputCheck(document.getElementById("year").value)){
            deletError(document.getElementById("Faculty"))
            addRedBorder(document.getElementById("year"))
            displayErrorMsg("please fill year field")
        }else if(emptyInputCheck(document.getElementById("email").value)){
            deletError(document.getElementById("year"))
            addRedBorder(document.getElementById("email"))
            displayErrorMsg("please fill email field")
        }else if(!emailRegex.test(document.getElementById("email").value)){
            displayErrorMsg("wrong email format ex.salma@gmail.com")
        }else if(emptyInputCheck(document.getElementById("building").value)){
            deletError(document.getElementById("email"))
            addRedBorder(document.getElementById("building"))
            displayErrorMsg("please fill this field")
        }else if(emptyInputCheck(document.getElementById("HNPYEARS").value)){
            deletError(document.getElementById("building"))
            addRedBorder(document.getElementById("HNPYEARS"))
            displayErrorMsg("please fill this field")
        }else if(emptyInputCheck(document.getElementById("hostelfood").value)){
            deletError(document.getElementById("HNPYEARS"))
            addRedBorder(document.getElementById("hostelfood"))
            displayErrorMsg("please fill this field")
        }else if(emptyInputCheck(document.getElementById("username").value)){
            deletError(document.getElementById("hostelfood"))
            addRedBorder(document.getElementById("username"))
            displayErrorMsg("please fill this field")
        }else if(emptyInputCheck(document.getElementById("pwd").value)){
            deletError(document.getElementById("username"))
            addRedBorder(document.getElementById("pwd"))
            displayErrorMsg("please fill this field")
        }else {
            deletError(document.getElementById("pwd"))

        }
    
    

})

  




