


document.addEventListener('DOMContentLoaded', ()=>{
    
    let checkInput = [false,false,false,false,false];    
    document.getElementById('inputID').addEventListener('blur', ()=>{
        
        let data = 'page=CheckID&data='+document.getElementById('inputID').value;
        connectAjax("post", "/index.php")
        setHeaderData("Content-type", 'application/x-www-form-urlencoded')
        setReplyAjax(()=>{
            if(xhr.readyState === 4){
                if(xhr.status === 200){
                     let result = (xhr.response);
                     document.getElementById('checkID').innerText = result == 0 ? "* ID is enavailable" : "* ID is unavailable";
                     document.querySelector('#checkID').style.color = result == 0 ? "blue" : "red";
                     checkInput[0] = result == 0 ? true : false;
                }
            }
        });
        sendAjax(data);

    },true);

    document.getElementById('inputPW').addEventListener('blur', ()=>{
        let password = document.getElementById('inputPW').value;
        let rePassword = document.getElementById('inputRePW').value;

        let text ='';
        let color = '';

        if(password == ''){
            text = '* Please enter your password';
            color = 'red';
            checkInput[1] = false;
        }else if(password.length < 8 ){
            text = '* Enter at least 8 characters in English';
            color = 'red';
            checkInput[1] = false;
        }else{
            text = '';
            color = 'blue';
            checkInput[1] = true;

            checkInput[2] = CheckPassword();
        }

        document.getElementById('checkPW').innerText = text;
        document.querySelector('#checkPW').style.color = color;

    },true);


    document.getElementById('inputRePW').addEventListener('blur', ()=>{
        checkInput[2] = CheckPassword();
    },true);

    document.getElementById('inputName').addEventListener('blur', ()=>{
        let name = document.getElementById('inputName').value;
        let result = false;

        let text = '';
        let color = 'red';

        if(name.length <= 0){
            text = '* Please enter your name';
            color = 'red';
            result = false;
        }else{
            text = '';
            color = 'blue';
            result = true;
        }

        document.getElementById('checkName').innerText = text;
        document.querySelector('#checkName').style.color = color;
        
        checkInput[3] = result;
    },true);

    document.getElementById('emailID').addEventListener('blur', ()=>{
        checkInput[4] = CheckEmail();
    },true);

    document.getElementById('emailDomain').addEventListener('blur', ()=>{
        checkInput[4] = CheckEmail();
    },true);

    document.getElementById('btnSignUp').addEventListener('click',()=>{
        if(checkInput[0] == false){
            alert('Enter your ID');
        }else if(checkInput[1] == false){
            alert('Enter your Password');
        }else if(checkInput[2] == false){
            alert('Enter your ConfirmPassword');
        }else if(checkInput[3] == false){
            alert('Enter your Name');
        }else if(checkInput[4] == false){
            alert('Enter your Email Address');
        }else{
            
            let id = document.getElementById('inputID').value;
            let pw = document.getElementById('inputPW').value;
            let name = document.getElementById('inputName').value;
            let tel = document.getElementById('tel1').value + '-' + document.getElementById('tel2').value + '-' +document.getElementById('tel3').value;
            let email = document.getElementById('emailID').value +'@'+ document.getElementById('emailDomain').value;

            let data = 'page=SignUpRequest&signUpID='+id+'&signUpPW='+pw+'&signUpName='+name+'&signUpTel='+tel+'&signUpEmail='+email;
            connectAjax("post", "/index.php")
            setHeaderData("Content-type", 'application/x-www-form-urlencoded')
            
            let token = localStorage.getItem("JWTAuth");
            if (token != null) {
                setHeaderData("Authorization", 'Bearer '+token);
            }

            setReplyAjax(()=>{
                if(xhr.readyState === 4){
                    if(xhr.status === 200){
                        let result = (xhr.response);
                        
                        if(result == 1){
                            alert('회원가입에 성공하셨습니다. 로그인을 진행해주세요.');
                        }else{
                            alert('회원가입에 실패하셨습니다. 관리자에게 문의 바랍니다.');
                        }
                        RequestPage('index.php', 'SignIn', null);
                    }
                }
            });
            sendAjax(data);
        }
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