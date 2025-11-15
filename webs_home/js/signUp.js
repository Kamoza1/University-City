let nationalNum=document.querySelector("#national")
let password=document.querySelector("#password")
let submitBtn=document.querySelector("#submitBtn")
let errorMsg=document.querySelector(".error")

let frm =document.querySelector(".frm")
let codeRegExpr=/^\d+$/;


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

function checkSignUpInfo(){
    if(emptyInputCheck(nationalNum.value)){
        addRedBorder(nationalNum);
        displayErrorMsg('national id required')
    }else if(nationalNum.value.length<14 || nationalNum.value.length >14){
      deletError(nationalNum)
      addRedBorder(password);
     displayErrorMsg('national id must be 14 number')
    }else if(!codeRegExpr.test(nationalNum.value)){
        displayErrorMsg("student code must be number only")
    }else if(emptyInputCheck(password.value)){
        deletError(nationalNum)
        addRedBorder(password);
      displayErrorMsg('password required')
    }else if(password.value.length<4){
      deletError(password)
      addRedBorder(password);
     displayErrorMsg('password must be 4 letters or more ')
    }else {
        deletError(password)
        deletError(nationalNum)
        submitBtn.setAttribute('type', "submit")
         window.location.href='index.html'
    }
}


submitBtn.addEventListener("click",function(e){
    e.preventDefault()
    checkSignUpInfo();
})

