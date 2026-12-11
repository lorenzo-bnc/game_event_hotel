function refreshPage(){
    window.location.reload();
}

function redirectionPage(page){
    window.location.href = page+".php";
}

async function subscribe(id_event){
    let data = await fetch('./AJAX/subscribe.php?idEvent='+id_event)
    let reponse = await data.text();

    if(reponse == 'true'){
        refreshPage()
    }
}

async function unsubscribe(id_event){
    let data = await fetch('./AJAX/unsubscribe.php?idEvent='+id_event)
    let reponse = await data.text();

    if(reponse == 'true'){
        refreshPage()
    }
}

async function edit(id_event){
    let data = await fetch('./AJAX/espace_orga.php?idEvent='+id_event)
    let reponse = await data.text();

    if(reponse == 'true'){
        refreshPage()
    }
}