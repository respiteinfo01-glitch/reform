<?php
/**
 * YouTube おすすめ動画セクション ショートコード
 *
 * 使用方法: 固定ページに [youtube_featured_videos] を挿入
 *
 * このコードをCode Snippetsプラグインに追加するか、
 * テーマのfunctions.phpに追加してください。
 */

// ショートコードの登録
add_shortcode('youtube_featured_videos', 'render_youtube_featured_videos');

function render_youtube_featured_videos() {
    ob_start();
    ?>
    <style>
    /* おすすめ動画セクション */
    .featured-videos-section {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 24px;
        font-family: 'Segoe UI', 'Helvetica Neue', 'Noto Sans JP', -apple-system, sans-serif;
    }

    .featured-videos-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .featured-videos-title {
        font-style: normal;
        font-weight: 700;
        font-size: 22px;
        color: #000000;
        letter-spacing: 1px;
        margin: 0;
        padding: 0;
    }

    .nav-arrows {
        display: flex;
        gap: 12px;
    }

    .nav-arrow {
        width: 44px;
        height: 44px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        border-radius: 4px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 16px;
        color: #374151;
    }

    .nav-arrow:hover {
        border-color: #9ca3af;
        background: #f9fafb;
        color: #111827;
    }

    .nav-arrow:active {
        background: #f3f4f6;
    }

    /* 動画カルーセル */
    .videos-carousel-wrapper {
        position: relative;
        overflow: hidden;
    }

    .videos-carousel {
        display: flex;
        gap: 24px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding: 8px 4px 20px 4px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .videos-carousel::-webkit-scrollbar {
        display: none;
    }

    /* 動画カード */
    .video-card {
        flex: 0 0 280px;
        text-decoration: none;
        color: inherit;
        transition: transform 0.3s ease;
        display: block;
    }

    .video-card:hover {
        transform: translateY(-6px);
    }

    .video-thumbnail-container {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        border-radius: 4px;
        overflow: hidden;
        background: #e5e7eb;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .video-card:hover .video-thumbnail-container {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .video-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .video-card:hover .video-thumbnail {
        transform: scale(1.08);
    }

    /* 再生ボタンオーバーレイ */
    .play-button-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 56px;
        height: 56px;
        background: rgba(0, 0, 0, 0.75);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .video-card:hover .play-button-overlay {
        background: #ff0000;
        transform: translate(-50%, -50%) scale(1.1);
    }

    .play-icon {
        width: 0;
        height: 0;
        border-style: solid;
        border-width: 9px 0 9px 16px;
        border-color: transparent transparent transparent #ffffff;
        margin-left: 3px;
    }

    /* 動画タイトル */
    .video-title {
        margin-top: 14px;
        font-style: normal;
        font-weight: 700;
        font-size: 14px;
        color: #000000;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .video-card:hover .video-title {
        color: #000000;
        text-decoration: underline;
    }

    .video-divider {
        width: 32px;
        height: 2px;
        background: #000000;
        margin-top: 12px;
        transition: width 0.3s ease;
    }

    .video-card:hover .video-divider {
        width: 50px;
    }

    /* レスポンシブ対応 */
    @media (max-width: 768px) {
        .featured-videos-section {
            padding: 0 16px;
            margin: 40px auto;
        }

        .featured-videos-title {
            font-size: 18px;
        }

        .video-card {
            flex: 0 0 220px;
        }

        .videos-carousel {
            gap: 16px;
        }

        .nav-arrows {
            gap: 8px;
        }

        .nav-arrow {
            width: 38px;
            height: 38px;
            font-size: 14px;
        }

        .play-button-overlay {
            width: 48px;
            height: 48px;
        }

        .play-icon {
            border-width: 7px 0 7px 12px;
        }

        .video-title {
            font-size: 13px;
            margin-top: 10px;
        }
    }

    @media (max-width: 480px) {
        .featured-videos-section {
            margin: 30px auto;
        }

        .featured-videos-title {
            font-size: 16px;
        }

        .video-card {
            flex: 0 0 180px;
        }

        .videos-carousel {
            gap: 12px;
        }

        .video-title {
            font-size: 12px;
            -webkit-line-clamp: 2;
        }

        .video-divider {
            margin-top: 8px;
        }
    }
    </style>

    <section class="featured-videos-section">
        <div class="featured-videos-header">
            <h2 class="featured-videos-title">オススメ動画</h2>
            <div class="nav-arrows">
                <button class="nav-arrow nav-prev" onclick="scrollVideosWithLoop(-1)" aria-label="前へ">
                    &#10094;
                </button>
                <button class="nav-arrow nav-next" onclick="scrollVideosWithLoop(1)" aria-label="次へ">
                    &#10095;
                </button>
            </div>
        </div>

        <div class="videos-carousel-wrapper">
            <div class="videos-carousel" id="videosCarousel">

                <!-- 動画1 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_1" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_1/maxresdefault.jpg" alt="リフォーム要望をすべて叶えてみたら" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">リフォーム要望をすべて叶えてみたら〇億円の御見積書...</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画2 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_2" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_2/maxresdefault.jpg" alt="ミラタップ10選" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">プロが惚れ込む映えアイテム【ミラタップ】１０選をショー...</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画3 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_3" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_3/maxresdefault.jpg" alt="在宅リフォーム" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">在宅リフォームで生活激変？リフォーム後のインタビューし...</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画4 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_4" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_4/maxresdefault.jpg" alt="天然木フローリング" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">天然木フローリング徹底解説【朝日ウッドテック】経年美化による..</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画5 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_5" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_5/maxresdefault.jpg" alt="エコカラット人気ランキング" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">リクシル【エコカラット】人気ランキングを公開!!オシャレで調湿、消臭...</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画6 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_6" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_6/maxresdefault.jpg" alt="在宅と仮住まいリノベーション" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">インタビュー、在宅と仮住まいリノベーション比較と内覧...</h3>
                    <div class="video-divider"></div>
                </a>

                <!-- 動画7 -->
                <a href="https://www.youtube.com/watch?v=VIDEO_ID_7" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail-container">
                        <img src="https://img.youtube.com/vi/VIDEO_ID_7/maxresdefault.jpg" alt="リクシルショールーム" class="video-thumbnail" loading="lazy">
                        <div class="play-button-overlay">
                            <div class="play-icon"></div>
                        </div>
                    </div>
                    <h3 class="video-title">突撃!!リクシルショールーム【キッチン比較】リシェル,ノクトを丁寧に...</h3>
                    <div class="video-divider"></div>
                </a>

            </div>
        </div>
    </section>

    <script>
    // ループ機能付きカルーセルスクロール
    function scrollVideosWithLoop(direction) {
        const carousel = document.getElementById('videosCarousel');
        if (!carousel) return;

        const scrollAmount = 300;
        const maxScrollLeft = carousel.scrollWidth - carousel.clientWidth;
        const currentScroll = carousel.scrollLeft;

        if (direction === 1) {
            // 右へスクロール
            if (currentScroll >= maxScrollLeft - 10) {
                // 終点に達したら最初に戻る
                carousel.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                carousel.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
        } else {
            // 左へスクロール
            if (currentScroll <= 10) {
                // 始点に達したら最後に移動
                carousel.scrollTo({
                    left: maxScrollLeft,
                    behavior: 'smooth'
                });
            } else {
                carousel.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            }
        }
    }

    // タッチスワイプ対応（モバイル用）
    (function() {
        const carousel = document.getElementById('videosCarousel');
        if (!carousel) return;

        let isDown = false;
        let startX;
        let scrollLeft;

        carousel.addEventListener('mousedown', (e) => {
            isDown = true;
            carousel.style.cursor = 'grabbing';
            startX = e.pageX - carousel.offsetLeft;
            scrollLeft = carousel.scrollLeft;
        });

        carousel.addEventListener('mouseleave', () => {
            isDown = false;
            carousel.style.cursor = 'grab';
        });

        carousel.addEventListener('mouseup', () => {
            isDown = false;
            carousel.style.cursor = 'grab';
        });

        carousel.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - carousel.offsetLeft;
            const walk = (x - startX) * 2;
            carousel.scrollLeft = scrollLeft - walk;
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}
