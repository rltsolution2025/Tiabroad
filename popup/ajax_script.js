function selectcinema()
{
         document.getElementById('pop_div').style.display='block';
        document.getElementById('html_pop').style.display='block';
        document.getElementById('pop_div').style.height=docht()+"px";
       
        window.scrollTo(0,0);
   return false;
}



function displaycity()
{
	
    document.getElementById('pop_div').style.display="block";
    document.getElementById("highlight").style.display="block";
    document.getElementById('pop_div').style.height=docht()+"px";
}
function closecity()
{
	
    document.getElementById('pop_div').style.display="none";    
    document.getElementById("highlight").style.display="none"; 
}
