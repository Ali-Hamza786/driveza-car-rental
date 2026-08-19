import Alpine from 'alpinejs'
import collapse from '@alpinejs/collapse'
import mask from '@alpinejs/mask'
 
Alpine.plugin(mask);
 
Alpine.plugin(collapse);
 
window.Alpine = Alpine;
 
Alpine.start();
