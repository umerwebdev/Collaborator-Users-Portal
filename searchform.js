const searchForm = document.getElementById('search-form')
const searchInput=document.getElementById('search-input')
searchForm.addEventListener('submit',sumbmitNot)
const searchResult=document.getElementById('search-Results')
const finalsearchResult=document.getElementById('final-search-results')
function sumbmitNot(e){
    e.preventDefault();
    console.log(e.target.value)
}

searchInput.addEventListener('keydown',(e)=>{
    searchResult.style.display='block';
    // finalsearchResult.textContent='Loading...'
    searchResult.innerHTML='Loading...'
    let targetValue=e.target.value.toLowerCase();
    console.log(targetValue)
    const xhr = new XMLHttpRequest();
xhr.open('GET','/FinalPhpProject/templates/search.inc.php?targetValue='+targetValue,true);
xhr.onload=function(){
if(xhr.status==200){
    searchResult.innerHTML=this.responseText
}
}
if(targetValue.length>=2);
xhr.send();
if(targetValue.length===0){
     searchResult.innerHTML=''
       searchResult.style.display='none';
}


})