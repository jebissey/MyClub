import CarouselManager from './CarouselManager.js';
import OrderReplyManager from './OrderReplyManager.js';
import SurveyReplyManager from './SurveyReplyManager.js';
class ArticleShow {
    constructor(config = {}) {
        this.articleId = config.articleId || null;
        this.userEmail = config.userEmail || '';
        this.isEditor = config.isEditor || false;
        this.carouselManager = null;
        this.surveyReplyManager = null;
        this.orderReplyManager = null;
    }
    init() {
        if (!this.articleId) {
            console.warn('Article ID not found. Some features may not work.');
            return;
        }
        if (document.getElementById('reply-survey-btn')) {
            this.initSurveyReplyManager();
        }
        if (document.getElementById('reply-order-btn')) {
            this.initOrderReplyManager();
        }
    }
    initCarouselManager() {
        try {
            this.carouselManager = new CarouselManager(this.articleId);
            this.carouselManager.init();
        }
        catch (error) {
            console.error('Error initializing carousel manager:', error);
        }
    }
    initSurveyReplyManager() {
        try {
            this.surveyReplyManager = new SurveyReplyManager(this.articleId, this.userEmail);
            this.surveyReplyManager.init();
        }
        catch (error) {
            console.error('Error initializing survey reply manager:', error);
        }
    }
    initOrderReplyManager() {
        try {
            this.orderReplyManager = new OrderReplyManager(this.articleId, this.userEmail);
            this.orderReplyManager.init();
        }
        catch (error) {
            console.error('Error initializing order reply manager:', error);
        }
    }
    async refreshCarousel() {
        if (this.carouselManager) {
            await this.carouselManager.loadCarouselItems();
        }
    }
    openSurveyModal() {
        if (this.surveyReplyManager) {
            this.surveyReplyManager.handleReplyClick();
        }
    }
}
document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('.container-fluid[data-article-id]');
    if (!container) {
        console.error('Container with data-article-id not found');
        return;
    }
    const config = {
        articleId: parseInt(container.dataset.articleId, 10) || null,
        userEmail: container.dataset.userEmail || '',
        isEditor: container.dataset.isEditor === '1',
    };
    if (!config.articleId) {
        console.error('Invalid article ID');
        return;
    }
    try {
        const articleShow = new ArticleShow(config);
        articleShow.init();
        window.articleShow = articleShow;
    }
    catch (error) {
        console.error('Error initializing ArticleShow:', error);
        if (typeof appendAlert === 'function') {
            appendAlert('Error initializing the page', 'danger');
        }
    }
});
export default ArticleShow;
