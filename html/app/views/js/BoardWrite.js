


document.addEventListener('DOMContentLoaded', ()=>{
    
    document.getElementById('writeBtn').addEventListener('click',()=>{
        let title = document.getElementById('title').value;
        let content = document.getElementById('content').value;
        let files = document.getElementById('files').value;
       
        let data = 'page=ActionBoardWrite&title='+title+'&content='+content+'&files='+files;
        connectAjax("post", "/index.php")
        setHeaderData("Content-type", 'application/x-www-form-urlencoded')
        setReplyAjax(()=>{
            if(xhr.readyState === 4){
                if(xhr.status === 200){
                    let result = (xhr.response);
                    
                    if(result == 1){
                        alert('회원가입에 성공하셨습니다. 로그인을 진행해주세요.');
                    }else{
                        alert('회원가입에 실패하셨습니다. 관리자에게 문의 바랍니다.');
                    }
                    RequestPage('index.php', 'SignIn');
                }
            }
        });
        sendAjax(data);
    },true);
})

function CheckPassword(){
    let password = document.getElementById('inputPW').value;
    let rePassword = document.getElementById('inputRePW').value;

    let result = false;
    if(password != rePassword){
        text = '* Password is not valid';
        color = 'red';
    }else{
        text = '';
        color = 'blue';
        result = true;
    }

    document.getElementById('checkRePW').innerText = text;
    document.querySelector('#checkRePW').style.color = color;

    return result;
}

function CheckEmail(){
    let emailID = document.getElementById('emailID').value;
    let emailDomain = document.getElementById('emailDomain').value;
    let result = false;

    let text = '';
    let color = 'red';

    if(emailID.length <= 0 || emailDomain.length <= 0){
        text = '* Incorrect email address';
        color = 'red';
        result = false;
    }else{
        text = '';
        color = 'blue';
        result = true;
    }

    document.getElementById('checkEmail').innerText = text;
    document.querySelector('#checkEmail').style.color = color;

    return result;
}