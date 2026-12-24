{{-- Click-to-enlarge Photo Lightbox Modal (500px x 800px) --}}
<style>
    #hero-photo-wrap {
        cursor: zoom-in;
    }
    #hero-photo-wrap:hover .hero-real-photo {
        transform: scale(1.015);
        border-color: rgba(255, 255, 255, 0.5);
    }
    .hero-real-photo {
        transition: transform .22s ease, border-color .22s ease;
    }
    .photo-lightbox-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(8, 20, 13, 0.84);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        animation: lbFadeIn .18s ease-out;
    }
    .photo-lightbox-backdrop.is-open {
        display: flex;
    }
    @keyframes lbFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .photo-lightbox-dialog {
        position: relative;
        width: 500px;
        height: 800px;
        max-width: 94vw;
        max-height: 94vh;
        background: #0F2318;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55);
        display: flex;
        flex-direction: column;
        animation: lbPopIn .2s cubic-bezier(.16, 1, .3, 1);
    }
    @keyframes lbPopIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .photo-lightbox-close {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(15, 35, 24, 0.82);
        color: #FFFFFF;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color .15s, transform .15s;
    }
    .photo-lightbox-close:hover {
        background: rgba(180, 35, 24, 0.9);
        transform: scale(1.06);
    }
    .photo-lightbox-media {
        flex: 1;
        min-height: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #09150E;
    }
    .photo-lightbox-media img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }
    .photo-lightbox-caption {
        padding: 12px 16px;
        background: #143823;
        color: #EAF5EC;
        font-size: 13.5px;
        font-weight: 600;
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
    }
</style>

<div id="photo-lightbox-modal" class="photo-lightbox-backdrop" role="dialog" aria-modal="true" aria-labelledby="photo-lightbox-caption">
    <div class="photo-lightbox-dialog">
        <button type="button" id="photo-lightbox-close" class="photo-lightbox-close" aria-label="{{ __('app.close_popup') }}" title="{{ __('app.close_popup') }}">
            ✕
        </button>
        <div class="photo-lightbox-media">
            <img id="photo-lightbox-img" src="" alt="{{ __('app.tree_real_photo_alt') }}">
        </div>
        <div id="photo-lightbox-caption" class="photo-lightbox-caption"></div>
    </div>
</div>

<script>
    (function () {
        const wrap = document.getElementById('hero-photo-wrap');
        const expandBtn = document.getElementById('btn-photo-expand');
        const sourceImg = document.getElementById('hero-tree-photo');
        const sourceTag = document.getElementById('hero-photo-tag');
        const sourceDate = document.getElementById('hero-photo-date');
        const modal = document.getElementById('photo-lightbox-modal');
        const modalImg = document.getElementById('photo-lightbox-img');
        const modalCaption = document.getElementById('photo-lightbox-caption');
        const closeBtn = document.getElementById('photo-lightbox-close');

        if (!wrap || !sourceImg || !modal || !modalImg) return;

        function openLightbox() {
            const src = sourceImg.getAttribute('src');
            if (!src) return;
            modalImg.src = src;
            if (modalCaption && sourceTag) {
                const title = sourceTag.textContent.trim();
                const dateText = sourceDate ? sourceDate.textContent.trim() : '';
                modalCaption.textContent = dateText ? `${title} (${dateText})` : title;
            }
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        wrap.addEventListener('click', openLightbox);
        if (expandBtn) {
            expandBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                openLightbox();
            });
        }
        wrap.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeLightbox);
        }

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    })();
</script>
