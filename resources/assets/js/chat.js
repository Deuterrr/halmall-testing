(function () {
    "use strict";

    var myElement1 = document.getElementById('chat-msg-scroll');
    new SimpleBar(myElement1, { autoHide: true });

    var myElement2 = document.getElementById('groups-tab-pane');
    new SimpleBar(myElement2, { autoHide: true });

    var myElement3 = document.getElementById('contacts-tab-pane');
    new SimpleBar(myElement3, { autoHide: true });

    var myElement4 = document.getElementById('main-chat-content');
    new SimpleBar(myElement4, { autoHide: true });

    // Close chat
    document.querySelector(".responsive-chat-close").addEventListener("click", () => {
        document.querySelector(".main-chart-wrapper").classList.remove("responsive-chat-open")
    });

    // Lightbox for videos
    var lightboxVideo = GLightbox({
        selector: '.glightbox'
    });
    lightboxVideo.on('slide_changed', ({ prev, current }) => {
        console.log('Prev slide', prev);
        console.log('Current slide', current);
    });

    // Function to change the info dynamically
    window.changeTheInfo = (element, name, img, status) => {
        document.querySelectorAll(".checkforactive").forEach((ele) => {
            ele.classList.remove("active");
        });
        element.closest("li").classList.add("active");

        // Update chat name
        document.querySelectorAll(".chatnameperson").forEach((ele) => {
            ele.innerText = name;
        });

        // Dynamically set the image URL
        let image = element.querySelector('img').src; // Dynamically resolved image URL
        document.querySelectorAll(".chatimageperson").forEach((ele) => {
            ele.src = image;
        });

        // Update chat status
        document.querySelectorAll(".chatstatusperson").forEach((ele) => {
            ele.classList.remove("online");
            ele.classList.remove("offline");
            ele.classList.add(status);
        });

        // Update status text
        document.querySelector(".chatpersonstatus").innerText = status;

        // Open chat view
        document.querySelector(".main-chart-wrapper").classList.add("responsive-chat-open");
    };
    
})();
new FgEmojiPicker({
    trigger: [".emoji-picker"],
    insertInto: document.querySelector(".chat-message-space"),
    closeButton: true,
    position: ['top', 'right'],
    preFetch: true,
    dir:"build/assets/libs/fg-emoji-picker/"
});