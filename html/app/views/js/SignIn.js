


document.addEventListener('DOMContentLoaded', ()=>{
    
    document.getElementById('btnSignInJWT').addEventListener('click',()=>{
            
        let id = document.getElementById('userID').value;
        let pw = document.getElementById('userPW').value;

        let data = 'page=ActionSignInJWT&userID='+id+'&userPW='+pw;
        connectAjax("post", "/index.php")
        setHeaderData("Content-type", 'application/x-www-form-urlencoded')

        let token = localStorage.getItem("JWTAuth");
        if (token != null) {
            setHeaderData("Authorization", 'Bearer '+token);
        }

        setReplyAjax(()=>{
            if(xhr.readyState === 4){
                if(xhr.status === 200){
                    let tokenJWT = xhr.getResponseHeader("Authorization");
                    console.log(tokenJWT);
                    if(tokenJWT != null){
                        localStorage.setItem("JWTAuth", tokenJWT);
                    }
                    

                    let result = (xhr.response);
                    document.documentElement.innerHTML = result;
                }
            }
        });
        sendAjax(data);
    },true);
})
