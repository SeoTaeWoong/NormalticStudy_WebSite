
function RequestPage(php, page, vals){

    // form 엘리먼트 생성
    const form = document.createElement('form');
    form.method = 'POST';  // 또는 GET
    form.action = php; // 전송할 서버 주소

    // input 요소 추가 (데이터 포함)
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'page';
    input.value = page;
    form.appendChild(input);


    if(vals != null){
        for(key in vals){
            const inputAdd = document.createElement('input');
            inputAdd.type = 'hidden';
            inputAdd.name = key;
            inputAdd.value = vals[key];
            form.appendChild(inputAdd);
        }
    }

    console.log(form.outerHTML);
    // form을 body에 추가하고 전송
    document.body.appendChild(form);
    form.submit();
}


function RequestPageJWT(php, page){

    let data = 'page='+page;
    connectAjax("post", php)
    setHeaderData("Content-type", 'application/x-www-form-urlencoded')

    let token = localStorage.getItem("JWTAuth");
    if (token != null) {
        setHeaderData("Authorization", 'Bearer '+token);
    }

    setReplyAjax(()=>{
        if(xhr.readyState === 4){
            if(xhr.status === 200){
                let result = (xhr.response);
                document.documentElement.innerHTML = result;
            }
        }
    });
    sendAjax(data);
}

function getToken(name){
    return document.cookie.match("(|;)?"+name+"=([^;]*)(;|$)")
}

const xhr = new XMLHttpRequest() //객체 인스턴스 생성

function connectAjax(method, url){
    xhr.open(method, url);
}

function setHeaderData(header, data){
    xhr.setRequestHeader(header, data);
}


function setReplyAjax(resultFunc){
    xhr.onreadystatechange = resultFunc;
}

function sendAjax(sendData){
    xhr.send(sendData);
}


function RequestAjax(sendData) {
    
    return $.ajax({
        url: "index.php",
        type: "post",
        data: sendData
    });
}