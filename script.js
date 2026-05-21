// =========================
// FILE: script.js
// =========================

function changeLang(lang){

    const title = document.getElementById("title");

    if(lang === "ru"){
        title.innerHTML = "Мои задачи";
    }

    if(lang === "kz"){
        title.innerHTML = "Менің тапсырмаларым";
    }

    if(lang === "en"){
        title.innerHTML = "My Tasks";
    }
}

if(Notification.permission !== "granted"){
    Notification.requestPermission();
}

setInterval(() => {

    if(Notification.permission === "granted"){
        new Notification("Reminder: Check your tasks!");
    }

}, 60000);