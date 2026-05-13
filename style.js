const nameval=document.getElementById("name");
const company=document.getElementById("companyName");
const email=document.getElementById("email");
const age=document.getElementById("age");
const message=document.getElementById("message");
const submit=document.getElementById("submit");

function validateForm(){

    var nameval=document.getElementById('name').value;
    var companyNameval=document.getElementById('companyName').value;
    var emailval=document.getElementById('email').value;
    var ageval=document.getElementById('age').value;
    var messageval=document.getElementById('message').value;


    if(nameval.trim() === ""){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }else if(companyNameval.trim() === ""){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }else if(emailval.trim() === ""){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }else if(ageval.trim() === ""){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }else if(messageval.trim() === ""){
        alert("必須項目が未入力です。入力内容をご確認ください。");
        return false;
    }else{
        return confirm(
            "下記の内容を本当に送信しますか？"+"\n"+"\n"+
            "お名前"+"➡"+nameval+"\n"+
            "会社名"+"➡"+companyNameval+"\n"+
            "メールアドレス"+"➡"+emailval+"\n"+
            "年齢"+"➡"+ageval+"\n"+
            "お問い合わせ内容"+"➡"+messageval+"\n"
        );
    }
}


const colorChange=document.querySelector('#btn');
let currentIndex=0;

colorChange.addEventListener("click",function(){
    
    const footer=document.getElementById("footer");
    var colors=["blue","red","yellow","gray"];
    

    footer.style.backgroundColor=colors[currentIndex];

    currentIndex=(currentIndex+1)%colors.length;


});






