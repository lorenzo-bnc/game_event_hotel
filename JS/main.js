function refreshPage(){
    window.location.reload();
}

function redirectionPage(page){
    window.location.href = page;
}

function preview_image(){
    let input_image = document.getElementById('preview')

    input_image.style.backgroundImage = url('')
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

async function end_event(id_event){
    let data = await fetch('./AJAX/end_event.php?idEvent='+id_event)
    let reponse = await data.text();
    
    if(reponse == 'true'){
        setTimeout(refreshPage, 1200)
    }
}

async function delete_event(id_event){
    let data = await fetch('./AJAX/delete_event.php?idEvent='+id_event)
    let reponse = await data.text();

    if(reponse == 'true'){
        refreshPage()
    }
}