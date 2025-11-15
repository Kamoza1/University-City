let studentType=document.querySelector('#studentType')
let nationalityType=document.querySelector('#nationalityType')
let reserveFormElement=document.querySelectorAll(".shared-inputs")

let startBtn=document.querySelector("#start")

let fields=document.querySelectorAll("form input")
let selects=document.querySelectorAll("form select")
let errorMsg=document.querySelector(".error")

let reserveBtn=document.querySelector("#reserve-btn")
let codeRegExpr=/^\d+$/;
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const egyptianPhoneNumberRegex = /^\+20\s\d{2}\s\d{3}\s\d{4}$/;


function hideDetect(first,second){
    reserveFormElement.forEach(e=>{
        if(e.classList.contains('shared-inputs')) {
            e.style.display='none'
       } 
       if (e.classList.contains("shared-inputs") && !(e.classList.contains(first)|| e.classList.contains(second))){
            e.style.display='block'
        }
       })
    
}

function showForm(){
    if(studentType.value.trim() === 'الطلاب القدامى' && nationalityType.value.trim() === 'مصرى'){
       hideDetect('wafeed','new-data')
    }else if(studentType.value.trim() === 'الطلاب القدامى' && nationalityType.value.trim() === 'وافد'){
        hideDetect('local','new-data')
    }else if(studentType.value.trim() === 'الطلاب المستجدين' && nationalityType.value.trim() === 'مصرى'){
        hideDetect('wafeed','old-data')
    }else if(studentType.value.trim() === 'الطلاب المستجدين' && nationalityType.value.trim() === 'وافد'){
        hideDetect("local","old-data")
    }
}

startBtn.addEventListener("click",function(){
    showForm()
})

//check for inputs 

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
    item.parentElement.lastElementChild.innerHTML=''
}  


function checkIfInptCorrect(inputs){
    inputs.forEach(e=>{
        if(e.getAttribute("id")==="National_id"){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='national number required'
            } else if(e.value.trim().length>14||e.value.trim().length<14){
                e.parentElement.lastElementChild.innerHTML='national number must be 14 number'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='code'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='student code required'
            } else if(!codeRegExpr.test(e.value)){
                e.parentElement.lastElementChild.innerHTML='student code must be number only'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='first_name'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='your name is required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='Date_of_birth'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='please enter your date of birth'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='address'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='please provide your address'
            }else {
                console.log("address")
                console.log("last child : " + e.parentElement.lastElementChild)
            deletError(e)
            }
        }else if(e.getAttribute("id")==='email'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='please provide your email'
            }else if(!emailRegex.test(e.value)){
                e.parentElement.lastElementChild.innerHTML='wrong format (ex) salma@gmail.com'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='contact_info'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='please provide your telephone number'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='phone'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='please provide your phone number'
            }else if(!egyptianPhoneNumberRegex.test(e.value)){
                e.parentElement.lastElementChild.innerHTML='wrong format (ex) +20 12 111 7777'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='father_name'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
                console.log("father name")
            deletError(e)
            }
        }else if(e.getAttribute("id")==='father_national_number'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(e.value.trim().length>14||e.value.trim().length<14){
                e.parentElement.lastElementChild.innerHTML='national number must be 14 number'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='father_telephone'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(!egyptianPhoneNumberRegex.test(e.value)){
                e.parentElement.lastElementChild.innerHTML='wrong format (ex) +20 12 111 7777'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='father_work'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='Guardian_name'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='National_Id_F'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(e.value.trim().length>14||e.value.trim().length<14){
                e.parentElement.lastElementChild.innerHTML='national number must be 14 number'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='Father_phone'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(!egyptianPhoneNumberRegex.test(e.value)){
                e.parentElement.lastElementChild.innerHTML='wrong format (ex) +20 12 111 7777'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='father_job'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='high_school_degree'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='high_school_gpa'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='rate_gpa'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='Pwd'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(e.value.trim().length<4){
                e.parentElement.lastElementChild.innerHTML='password must be 4 digets or more'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='Confirm_Pwd'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else if(e.value.trim().toLowerCase() !== document.querySelector("#Pwd").value.trim().toLowerCase()){
                e.parentElement.lastElementChild.innerHTML='do not match password'

            }else {
            deletError(e)
            }
        }else if(e.getAttribute("id")==='passport'){
            if(emptyInputCheck(e.value)){
                addRedBorder(e)
                e.parentElement.lastElementChild.innerHTML='this field required'
            }else {
            deletError(e)
            }
        }
    })
}


function checkForSelectItems(select){
    select.forEach(e=>{
        if(e.value ==='choose'){
            e.parentElement.lastElementChild.innerHTML='required'
        }else {
            deletError(e)
        }
    })
}

reserveBtn.addEventListener("click",function(e){
    !document.querySelector('#instruction').checked?document.querySelector(".last").innerHTML='please select this field':
    document.querySelector(".last").innerHTML='';
    e.preventDefault()
    checkIfInptCorrect(fields)
    checkForSelectItems(selects)
})

