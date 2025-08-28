importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
   
firebase.initializeApp({
    apiKey: "AIzaSyAkclXvbjxaJsSodpWnTBRBgQFCgNZdT9s",
    authDomain: "sai-live-d7898.firebaseapp.com",
    projectId: "sai-live-d7898",
    storageBucket: "sai-live-d7898.appspot.com",
    messagingSenderId: "370885106082",
    appId: "1:370885106082:web:49207c944c3699b5e73afb",
    measurementId: "G-KY4M73B8M8"
});
  
const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function({data:{title,body}}) {
    return self.registration.showNotification(title,{body});
});