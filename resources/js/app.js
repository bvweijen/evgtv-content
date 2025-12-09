import './bootstrap';
import $ from 'jquery';
import SimpleSlider from 'simpleslider-js';
import 'simpleslider-js/dist/simpleslider.min.css';
import 'jquery-countdown';

if ($('.simple-slider-10000').length) {
    new SimpleSlider('.simple-slider-10000', {
        speed: 750,
        delay: 10000,
        autoplay: true,
    });
}

if ($('.simple-slider-8000').length) {
    new SimpleSlider('.simple-slider-8000', {
        speed: 750,
        delay: 8000,
        autoplay: true,
    });
}

$('#countdown').countdown('2024/06/14', function(event) {
    $('#days').text(event.strftime('%D'));
    $('#hours').text(event.strftime('%H'));
    $('#minutes').text(event.strftime('%M'));
    $('#secondes').text(event.strftime('%S'));
});
