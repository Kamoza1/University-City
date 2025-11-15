let nationalNumber=document.querySelector('#national') 
let enquiryBtn=document.querySelector('#enquiryBtn')
let enquiryDiv=document.querySelector('.enquiry')
let errorMsg =document.querySelector(".error")


let prevValue=''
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


function divCreator(firstChild,secondChild,fChildCont,sChildCont){
    let div=document.createElement('div')
    let element1=document.createElement(firstChild)
    let element2=document.createElement(secondChild)

    element1.innerHTML=`${fChildCont}`;
    element2.innerHTML=`${sChildCont}`;
   

    div.appendChild(element1)
    div.appendChild(element2)
    return div;

}

function createResultDiv(studentName='unknown',stateResult='unknown',roomNumber='unknown',national='unknown',phone='unknown'){
    let mainDiv=document.createElement("div");

    mainDiv.appendChild(divCreator('p','p','اسم الطالب',studentName))
    mainDiv.appendChild(divCreator('p','p','الحاله',stateResult))
    mainDiv.appendChild(divCreator('p','p','رقم الغرفه',roomNumber))
    mainDiv.appendChild(divCreator('p','p','رقم القومى',national))
    mainDiv.appendChild(divCreator('p','p','رقم التليفون',phone))
    // foodQRgenerator(national)
    let QRElement=document.createElement("p")
    QRElement.setAttribute("id","qr-code")
    mainDiv.appendChild(QRElement)
    clearQR(QRElement);
    generateQrCode(national,QRElement)
    mainDiv.classList.add("mainDiv")
    enquiryDiv.appendChild(mainDiv)

}

function enquiry(){
    if(emptyInputCheck(nationalNumber.value)){
        addRedBorder(nationalNumber)
        displayErrorMsg("national number required")
    }else if(nationalNumber.value.length<14||nationalNumber.value.length>14){
        displayErrorMsg("national number must be 14 number")
    }else if(!codeRegExpr.test(nationalNumber.value)){
        displayErrorMsg("student code must be number only")
    }else {
        deletError(nationalNumber);
        //pass enquiry result to this function
        createResultDiv();
        enquiryBtn.setAttribute("disabled",true)
    }
}

enquiryBtn.addEventListener("click",function(){
    enquiry();
})


nationalNumber.addEventListener("change",function(){
    enquiryBtn.removeAttribute("disabled");
    enquiryDiv.lastElementChild.classList.contains("mainDiv")?enquiryDiv.lastElementChild.remove():null
})

//create QR for each student

function generateQrCode(url,element){
    const qr = new QRCode(element, {
    text: url,
    width: 300,
    height: 300,
    });
}

function clearQR (element)  {
    element.innerHTML = "";
}
    
    