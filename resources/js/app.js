import Alpine from 'alpinejs';
import axios from 'axios';
import { videoFormStudio } from './video-studio';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.videoFormStudio = videoFormStudio;
window.Alpine = Alpine;

Alpine.start();
