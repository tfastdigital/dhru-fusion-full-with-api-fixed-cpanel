<?php
echo "\n\n";
if (!$isgetcont) {
    echo "</div>\n<a href=\"#\" class=\"ap-back-top\" onclick=\"window.scrollTo({top:0,behavior:'smooth'});return false;\" title=\"Back to top\">&#9650;</a>\n<script>\nfunction apToggleDark(){document.body.classList.toggle('ap-dark');try{localStorage.setItem('ap_dark',document.body.classList.contains('ap-dark')?'1':'0');}catch(e){}}\n(function(){try{if(localStorage.getItem('ap_dark')==='1'){document.body.classList.add('ap-dark');}}catch(e){}})();\nfunction apFilterMenu(q){q=(q||'').toLowerCase();document.querySelectorAll('#apMenuList .ap-menu-group').forEach(function(g){var txt=g.textContent.toLowerCase();var match=!q||txt.indexOf(q)!==-1;g.style.display=match?'':'none';if(q&&match){g.classList.add('open');}});}\n</script>\n</body>\n</html>\n";
}

?>