let userName = document.querySelector("input[name='name']");
let phone = document.querySelector("input[name='phone']");
let msg = document.querySelector("textarea[name='message']");
let errorMsg = document.querySelector(".error");
let form = document.querySelector("form");

const egyptianPhoneNumberRegex = /^\+20\s\d{2}\s\d{3}\s\d{4}$/;

function addRedBorder(item) {
    item.style.borderBottom = 'red solid 1px';
}

function displayErrorMsg(msg) {
    errorMsg.innerHTML = msg;
    errorMsg.style.color = 'red';
    errorMsg.style.fontSize = '12px';
    errorMsg.style.margin = '0';
}

function removeRedBorder(item) {
    item.style.borderBottom = '1px solid black';
}

function isEmpty(input) {
    return !input || input.trim() === '';
}

function checkInfo() {
    if (isEmpty(userName.value)) {
        addRedBorder(userName);
        displayErrorMsg('اسم المستخدم مطلوب');
    } else if (isEmpty(phone.value)) {
        removeRedBorder(userName);
        addRedBorder(phone);
        displayErrorMsg('رقم الهاتف مطلوب');
    } else if (!egyptianPhoneNumberRegex.test(phone.value)) {
        displayErrorMsg('صيغة رقم الهاتف غير صحيحة');
    } else if (isEmpty(msg.value)) {
        removeRedBorder(phone);
        addRedBorder(msg);
        displayErrorMsg('الرجاء كتابة رسالتك');
    } else {
        removeRedBorder(userName);
        removeRedBorder(phone);
        removeRedBorder(msg);
        errorMsg.innerHTML = '';
    }
}

form.addEventListener("submit", function(e) {
    e.preventDefault();
    checkInfo();
});
