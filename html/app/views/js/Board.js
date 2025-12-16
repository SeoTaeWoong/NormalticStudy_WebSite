document.addEventListener('DOMContentLoaded', ()=>{
    
    let titleClick = document.querySelectorAll('.clickTitle');

    titleClick.forEach((target)=> target.addEventListener('click',()=>{
        
        seq = target.previousElementSibling.textContent;

        RequestPage('index.php', 'BoardInfo', {"seq": seq});

    },true));

    let pageClick = document.querySelectorAll('.pages');
    let searchKeyword = document.querySelector('.searchKeyword').value;

    pageClick.forEach((target)=> target.addEventListener('click',()=>{
        
        num = target.textContent;
        console.log(searchKeyword);
        RequestPage('index.php', 'Board', {"num": num, "search": searchKeyword});

    },true));

})
