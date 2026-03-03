<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/jquery.poptrox.min.js"></script>
<script src="assets/js/browser.min.js"></script>
<script src="assets/js/breakpoints.min.js"></script>
<script src="assets/js/util.js"></script>
<script src="assets/js/main.js"></script>

<script>
$(window).on('load', function(){
    $('#initialLoader').fadeOut(600);
});

$(document).ready(function(){

    $('.lazy-img').each(function(){

        var img = $(this);
        var wrapper = img.closest('.img-wrapper');
        var loader = wrapper.find('.custom-loader');

        img.attr('src', img.data('src'));

        img.on('load', function(){
            loader.fadeOut(300, function(){
                img.fadeIn(400);
            });
        });

    });

});
</script>