$(document).ready(function() {
    // Array of image paths
    let images = [
        "chocolate/choco3.webp",
        "chocolate/chocoin.jpg",
        "chocolate/chocoind.jpg",
        "chocolate/dark.jpg",
    ];
    
    // Add all images to the container
    $.each(images, function(index, src) {
        let imgClass = index === 0 ? 'active' : ''; // First image is active
        $('#slideshow-container').append(`<img src="${src}" class="${imgClass}" alt="Chocolate Image ${index+1}">`);
    });
    
    // Function to rotate images
    function rotateImages() {
        let $active = $('.slideshow-container img.active');
        let $next = $active.next('img').length ? $active.next('img') : $('.slideshow-container img:first');
        
        $active.removeClass('active');
        $next.addClass('active');
    }
    
    // Set the interval for the slideshow
    setInterval(rotateImages, 3000);
});
