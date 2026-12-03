import { BookingView } from '../reservation/assets/js/view/BookingView.js';

document.addEventListener('DOMContentLoaded', () => {
    const view = new BookingView();
    view.initCanvasAnimation();
});