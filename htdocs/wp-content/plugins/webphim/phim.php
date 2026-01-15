<?php
/*
Plugin Name: Phim Slider
Description: Hiển thị slider phim nổi tiếng từ API TMDb.
Version: 1.1
Author: ChatGPT
*/

// phim series nổi tiếng_ TV TOP
function slideshow_tv_top_rated_shortcode() {
    ob_start();
    ?>
    <!-- SwiperJS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style>
    
    .tv-card {
    background-color: #111;
    color: #fff;
    padding: 10px;
    border-radius: 12px;
    text-align: center;
    height: 100%; 
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    }

    .tv-card img {
    width: 100%;
    border-radius: 10px;
    object-fit: cover;
    margin-bottom: 10px;
    }

    .tv-card .title {
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    }

    .tv-card p {
    margin: 4px 0;
    font-size: 14px;
    line-height: 1.3;
    word-break: break-word;
    }

    .tv-top-wrapper {
    background-color: #111; /* khung đen */
    padding: 30px;
    border-radius: 12px;
    margin: 40px 0;
}

/* Cập nhật lại phần swiper-slide để có khoảng trắng đều */
.swiper-slide {
    background-color: #111;
}

    </style>

    

    <div class="tv-top-wrapper">
    <div class="swiper tv-show-swiper">
        <div class="swiper-wrapper" id="tvShowContainer"></div>
        <div class="swiper-pagination"></div>
    </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const apiKey = '1939cf598c6d677acd9393d3c6662cdb';
            const tvApi = `https://api.themoviedb.org/3/tv/top_rated?language=en-US&page=1&api_key=${apiKey}`;
            const genreApi = `https://api.themoviedb.org/3/genre/tv/list?language=en-US&api_key=${apiKey}`;
            
            const [tvRes, genreRes] = await Promise.all([
                fetch(tvApi).then(res => res.json()),
                fetch(genreApi).then(res => res.json())
            ]);

            const genreMap = {};
            genreRes.genres.forEach(g => {
                genreMap[g.id] = g.name;
            });

            const container = document.getElementById('tvShowContainer');
            tvRes.results.slice(0, 20).forEach(tv => {
                const poster = tv.poster_path
                    ? `https://image.tmdb.org/t/p/w300${tv.poster_path}`
                    : 'https://via.placeholder.com/300x450?text=No+Image';
                const genres = tv.genre_ids.map(id => genreMap[id]).join(', ') || 'N/A';
                
               const html = `
    <div class="swiper-slide">
        <a href="https://notmyphim.42web.io/2025/07/19/chi-tiet-tv-shows/?id=${tv.id}" style="text-decoration: none;">
            <div class="tv-card">
                <img src="${poster}" alt="${tv.name}">
                <p class="title" title="${tv.name}">${tv.name}</p>
                <p>⭐ ${tv.vote_average.toFixed(1)} &nbsp; 👤 ${tv.vote_count}</p>
                <p>📅 ${tv.first_air_date || 'N/A'}</p>
                <p>📂 ${genres}</p>
            </div>
        </a>
    </div>
`;

                container.innerHTML += html;
            });

            new Swiper('.tv-show-swiper', {
                slidesPerView: 6,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    0: { slidesPerView: 2 },
                    640: { slidesPerView: 3 },
                    1024: { slidesPerView: 6 }
                }
            });
        });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('slideshow_tv', 'slideshow_tv_top_rated_shortcode');






// phim nổi bật - slideshow
function slider_phim_noi_bat() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    
    // Lấy danh sách thể loại để ánh xạ genre_id thành tên
    $genres_url = "https://api.themoviedb.org/3/genre/movie/list?api_key={$api_key}&language=en-US";
    $genres_response = wp_remote_get($genres_url);
    $genres_data = json_decode(wp_remote_retrieve_body($genres_response), true);
    $genre_map = [];

    if (!empty($genres_data['genres'])) {
        foreach ($genres_data['genres'] as $genre) {
            $genre_map[$genre['id']] = $genre['name'];
        }
    }

    // Lấy danh sách phim nổi bật
    $url = "https://api.themoviedb.org/3/movie/popular?api_key={$api_key}&language=en-US&page=1";
    $response = wp_remote_get($url);

    if (is_wp_error($response)) {
        return '<p>Không thể kết nối tới TMDb.</p>';
    }

    $data = json_decode(wp_remote_retrieve_body($response));
    if (empty($data->results)) {
        return '<p>Không có dữ liệu phim.</p>';
    }

    $output = '<div class="swiper mySwiper">';
    $output .= '<div class="swiper-wrapper">';

    foreach ($data->results as $item) {
        $title = $item->title ?? 'Không rõ';
        $overview = $item->overview ?? '';
        $id = $item->id;
        $poster = $item->backdrop_path ? 'https://image.tmdb.org/t/p/original' . $item->backdrop_path : '';
        $vote = number_format($item->vote_average, 1);
        $vote_count = number_format($item->vote_count);
        $year = isset($item->release_date) ? date('Y', strtotime($item->release_date)) : 'N/A';
        $genres = [];

        // Gán tên thể loại từ genre_ids
        if (!empty($item->genre_ids)) {
            foreach ($item->genre_ids as $gid) {
                if (isset($genre_map[$gid])) {
                    $genres[] = $genre_map[$gid];
                }
            }
        }

        $genre_text = implode(', ', $genres);

        $detail_url = home_url('/chi-tiet-phim/') . '?id=' . $id;

        $output .= '<div class="swiper-slide" style="position: relative; color: #fff;">';
        $output .= '<img src="' . esc_url($poster) . '" style="width:100%; height: 400px; object-fit: cover;">';
        $output .= '<div style="position: absolute; bottom: 30px; left: 30px; background: rgba(0,0,0,0.6); padding: 15px; border-radius: 8px; max-width: 600px;">';
        $output .= '<h2 style="margin-bottom: 5px; color: #fff;">' . esc_html($title) . ' (' . $year . ')</h2>';
        $output .= '<p>⭐ ' . $vote . ' | 👥 ' . $vote_count . '</p>';
        if ($genre_text) {
            $output .= '<p>🎬 ' . esc_html($genre_text) . '</p>';
        }
        $output .= '<p style="max-width: 550px;">' . esc_html(wp_trim_words($overview, 30)) . '</p>';
        $output .= '<a href="' . esc_url($detail_url) . '" style="color: red; font-weight: bold;">▶ Play</a>';
        $output .= '</div>';
        $output .= '</div>';
    }

    $output .= '</div>'; // .swiper-wrapper
    $output .= '</div>'; // .swiper

    // JS khởi tạo Swiper
    $output .= "
    <script>
        const swiper = new Swiper('.mySwiper', {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
        });
    </script>
    ";

    return $output;
}
add_shortcode('slider_phim_noi_bat', 'slider_phim_noi_bat');



// phim slider
/*add_shortcode('phim_slider', 'phim_slider_ast_shortcode');
function phim_slider_ast_shortcode() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    $url = "https://api.themoviedb.org/3/movie/popular?api_key=$api_key&language=en-US&page=1";

    $response = wp_remote_get($url);
    if (is_wp_error($response)) return '<p>Lỗi khi gọi API</p>';

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    if (empty($data['results'])) return '<p>Không có phim nào</p>';

    $output = '<div class="phim-slider-wrapper"><div class="phim-slider">';

    foreach ($data['results'] as $phim) {
        $title = esc_html($phim['title']);
        $poster = 'https://image.tmdb.org/t/p/w300' . $phim['poster_path'];
        $date = $phim['release_date'];
        $vote = $phim['vote_average'];
        $vote_count = $phim['vote_count'];
        $link = site_url('/chi-tiet-phim/?id=' . $phim['id']);

        $output .= "<div class='phim-item'>";
        $output .= "<a href='$link'><img src='$poster' alt='$title'></a>";
        $output .= "<p class='phim-title'><a href='$link'>$title</a></p>";
        $output .= "<p class='phim-info'>⭐ $vote | 👥 $vote_count | 📅 " . date('d/m/Y', strtotime($date)) . "</p>";
        $output .= "</div>";
    }

    $output .= '</div></div>';
    return $output;
}*/

// Shortcode [phim_dang_chieu]
add_shortcode('phim_dang_chieu', 'phim_dang_chieu_shortcode');
function phim_dang_chieu_shortcode() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    $url = "https://api.themoviedb.org/3/movie/now_playing?language=en-US&page=1";

    $response = wp_remote_get($url, [
        'headers' => [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ',
            'accept' => 'application/json'
        ]
    ]);

    if (is_wp_error($response)) return '<p>Lỗi khi gọi API.</p>';
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (empty($data['results'])) return '<p>Không có phim nào đang chiếu.</p>';

    $output = '<div class="phim-dang-chieu" style="display:flex; flex-wrap:wrap; gap:48px;">';

    foreach ($data['results'] as $phim) {
        $title = esc_html($phim['title']);
        $poster = 'https://image.tmdb.org/t/p/w300' . $phim['poster_path'];
        $movie_id = $phim['id'];
        $vote = $phim['vote_average'];
        $vote_count = $phim['vote_count'];
        $release = $phim['release_date'];

        $detail_link = site_url('/chi-tiet-phim/?id=' . $movie_id);

        $output .= '<div class="phim-item">';
        $output .= "<a href='$detail_link'><img src='$poster' alt='$title'></a>";
        $output .= "<p class='phim-title'>$title</p>";
        $output .= "<p class='phim-info'>⭐ $vote | 👥 $vote_count"; 
        $output .= "<span>📅 " . date('d/m/Y', strtotime($release)) . "</span>";
        $output .= '</div>';
    }

    $output .= '</div>';
    return $output;
}

// Shortcode [phim_top]
add_shortcode('phim_top', 'phim_top_slider_func');
function phim_top_slider_func() {
    $response = wp_remote_get('https://api.themoviedb.org/3/movie/top_rated?language=en-US&page=1', [
        'headers' => [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ',
            'accept' => 'application/json',
        ]
    ]);

    if (is_wp_error($response)) return '<p>Lỗi khi gọi API.</p>';
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    if (empty($data['results'])) return '<p>Không có phim nào.</p>';

    $output = '<div class="phim-slider-wrapper"><div class="phim-slider">';

    foreach ($data['results'] as $phim) {
        $title = esc_html($phim['title']);
        $poster = 'https://image.tmdb.org/t/p/w300' . $phim['poster_path'];
        $movie_id = $phim['id'];
        $vote = $phim['vote_average'];
        $vote_count = $phim['vote_count'];
        $release = $phim['release_date'];
        $link = site_url('/chi-tiet-phim/?id=' . $movie_id);

        $output .= '<div class="phim-item">';
        $output .= "<a href='$link'><img src='$poster' alt='$title'></a>";
        $output .= "<p class='phim-title'>$title</p>";
        $output .= "<p class='phim-info'>";
        $output .= "<p class='phim-info'>⭐ $vote | 👥 $vote_count"; 
        $output .= "<span>📅 " . date('d/m/Y', strtotime($release)) . "</span>";
        $output .= "</p>";
        $output .= '</div>';
    }

    $output .= '</div></div>';
    return $output;
}

// TV show
add_shortcode('tv_show', 'tv_show_func');
function tv_show_func() {
    $response = wp_remote_get('https://api.themoviedb.org/3/tv/popular?language=en-US&page=1', [
        'headers' => [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ',
            'accept' => 'application/json',
        ]
    ]);

    if (is_wp_error($response)) return '<p>Lỗi khi gọi API.</p>';

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (empty($data['results'])) return '<p>Không có TV show nào.</p>';

    ob_start();
    ?>
    <div class="phim-slider-wrapper">
        <div class="phim-slider">
            <?php foreach ($data['results'] as $tv):
                $title = esc_html($tv['name']);
                $poster = $tv['poster_path'] ? 'https://image.tmdb.org/t/p/w300' . $tv['poster_path'] : 'https://via.placeholder.com/300x450?text=No+Image';
                $tv_id = $tv['id'];
                $vote = number_format($tv['vote_average'], 1);
                $vote_count = $tv['vote_count'];
                $release = !empty($tv['first_air_date']) ? date('d/m/Y', strtotime($tv['first_air_date'])) : 'N/A';
                $link = site_url('/chi-tiet-tv-shows/?id=' . $tv_id);
            ?>
            <div class="phim-item">
                <a href="<?php echo esc_url($link); ?>">
                    <img src="<?php echo esc_url($poster); ?>" alt="<?php echo $title; ?>">
                </a>
                <p class="phim-title"><?php echo $title; ?></p>
                <p class="phim-info">
                    <span>⭐ <?php echo $vote; ?> | 👥 <?php echo $vote_count; ?></span>
                    <span>📅 <?php echo $release; ?></span>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

















// trang chi tiet phim
add_shortcode('film_detail', 'film_detail_shortcode');
function film_detail_shortcode() {
    if (!isset($_GET['id'])) {
        return '<p>Không tìm thấy ID phim.</p>';
    }

    $movie_id = intval($_GET['id']);

    // Gọi API TMDb
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.themoviedb.org/3/movie/$movie_id?language=en-US",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ",
            "accept: application/json"
        ],
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) return "<p>Lỗi khi gọi API: $err</p>";
    $data = json_decode($response, true);
    if (empty($data)) return '<p>Không có thông tin phim.</p>';

    // Lấy thông tin từ API
    $title = esc_html($data['title']);
    $poster = 'https://image.tmdb.org/t/p/w500' . $data['poster_path'];
    $release_year = isset($data['release_date']) ? substr($data['release_date'], 0, 4) : '';
    $genres = implode(', ', array_column($data['genres'], 'name'));
    $overview = esc_html($data['overview']);
    $vote = number_format($data['vote_average'], 1) . ' / 10';
    $votes = number_format($data['vote_count']);

    $output = "<div class='film-detail' style='display:flex;gap:20px;flex-wrap:wrap;background:#f8f8f8;padding:20px;border-radius:10px;max-width:900px'>";
    $output .= "<div class='poster'><img src='$poster' alt='$title' style='max-width:300px;border-radius:10px'></div>";
    $output .= "<div class='info' style='flex:1'>";
    $output .= "<h2 style='margin-top:0'>$title ($release_year)</h2>";
    $output .= "<p><strong>Thể loại:</strong> $genres</p>";
    $output .= "<p><strong>Đánh giá:</strong> $vote từ $votes lượt</p>";
    $output .= "<p><strong>Nội dung:</strong> $overview</p>";
    $output .= "</div>";
    $output .= "</div>";

    return $output;
}

// trang chi tiet TV SHOws
add_shortcode('tvshow_detail', 'tvshow_detail_func');
function tvshow_detail_func() {
    if (!isset($_GET['id'])) return '<p>Không tìm thấy TV Show.</p>';
    $id = intval($_GET['id']);

    $response = wp_remote_get("https://api.themoviedb.org/3/tv/$id?language=en-US", [
        'headers' => [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ',
            'accept' => 'application/json',
        ]
    ]);

    if (is_wp_error($response)) return '<p>Lỗi khi gọi API.</p>';
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (empty($data)) return '<p>Không có dữ liệu.</p>';

    $title = esc_html($data['name']);
    $overview = esc_html($data['overview']);
    $poster = 'https://image.tmdb.org/t/p/w500' . $data['poster_path'];
    $genres = implode(', ', array_column($data['genres'], 'name'));
    $first_air = date('d/m/Y', strtotime($data['first_air_date']));

    return "
        <div style='display:flex; gap:20px;'>
            <img src='$poster' style='width:300px; border-radius:10px;'>
            <div>
                <h2>$title</h2>
                <p><strong>Thể loại:</strong> $genres</p>
                <p><strong>Ngày phát sóng:</strong> $first_air</p>
                <p>$overview</p>
            </div>
        </div>
    ";
}








// Shortcode [phim_embed] - Chỉ nhúng video thuần
add_shortcode('phim_embed', 'phim_only_embed_shortcode');
function phim_only_embed_shortcode() {
    if (!isset($_GET['id'])) {
        return '<p>Thiếu ID phim.</p>';
    }

    $movie_id = intval($_GET['id']);
    $embed_url = "https://donkey.to/watch-now?type=movie&id=$movie_id";

    ob_start();
    ?>
    <div style="position: relative; width: 100%; height: 700px; overflow: hidden;">
        <!-- Lớp che phía trên -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; background: #f8f8f8; z-index: 2;"></div>

        <!-- iframe video -->
        <iframe 
            src="<?php echo esc_url($embed_url); ?>" 
            width="100%" 
            height="700" 
            frameborder="0" 
            allowfullscreen 
            style="border:none; margin:0; padding:0; overflow:hidden; display:block; position: absolute; top: -100px; left: 0; z-index: 1;">
        </iframe>
    </div>
    <?php
    return ob_get_clean();
}


add_shortcode('tv_embed', 'tv_embed_shortcode');
function tv_embed_shortcode() {
    if (!isset($_GET['id'])) {
        return '<p>Không có ID TV Show để hiển thị video.</p>';
    }

    $tv_id = intval($_GET['id']);
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    $access_token = 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ';

    // Gọi API để lấy thông tin TV show (bao gồm số mùa)
    $tv_response = wp_remote_get("https://api.themoviedb.org/3/tv/$tv_id?language=en-US", [
        'headers' => [
            'Authorization' => $access_token,
            'accept' => 'application/json'
        ]
    ]);

    if (is_wp_error($tv_response)) return '<p>Lỗi khi lấy dữ liệu TV show.</p>';

    $tv_data = json_decode(wp_remote_retrieve_body($tv_response), true);
    if (empty($tv_data['seasons'])) return '<p>Không tìm thấy dữ liệu mùa phim.</p>';

    ob_start();
    ?>
    <div id="tv-embed-player" style="position: relative; width: 100%; height: 700px; overflow: hidden;">
    <!-- Lớp che phía trên -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; background: #f8f8f8; z-index: 2;"></div>

    <!-- iframe video -->
    <iframe id="tv-iframe"
            src=""
            width="100%" height="700"
            frameborder="0"
            allowfullscreen
            style="border:none;margin:0;padding:0;overflow:hidden;display:block;position: absolute; top: -100px; left: 0; z-index: 1;">
    </iframe>
    </div>


    <div style="margin: 15px 0;">
        <label for="season-select">Chọn mùa:</label>
        <select id="season-select" style="padding: 6px;">
            <?php foreach ($tv_data['seasons'] as $season): ?>
                <?php if ($season['season_number'] > 0): ?>
                    <option value="<?php echo $season['season_number']; ?>">
                        Mùa <?php echo $season['season_number']; ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="episode-buttons" style="margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px;"></div>

    <script>
    const tvId = <?php echo $tv_id; ?>;
    const accessToken = "<?php echo $access_token; ?>";

    async function fetchEpisodes(season) {
        const url = `https://api.themoviedb.org/3/tv/${tvId}/season/${season}?language=en-US`;

        const response = await fetch(url, {
            headers: {
                'Authorization': accessToken,
                'accept': 'application/json'
            }
        });

        const data = await response.json();
        const episodes = data.episodes || [];

        const buttonsContainer = document.getElementById('episode-buttons');
        buttonsContainer.innerHTML = '';

        episodes.forEach(ep => {
            const btn = document.createElement('button');
            btn.textContent = `Tập ${ep.episode_number}`;
            btn.style.cssText = 'padding: 8px 12px; border: none; background: #444; color: #fff; border-radius: 5px; cursor: pointer;';
            btn.onclick = () => {
                const iframe = document.getElementById('tv-iframe');
                iframe.src = `https://donkey.to/watch-now?type=tv&id=${tvId}&seasonId=${season}&episodeId=${ep.episode_number}`;
            };
            buttonsContainer.appendChild(btn);
        });

        // Auto load tập 1
        if (episodes.length > 0) {
            document.getElementById('tv-iframe').src =
                `https://donkey.to/watch-now?type=tv&id=${tvId}&seasonId=${season}&episodeId=1`;
        }
    }

    // Khi chọn mùa
    document.getElementById('season-select').addEventListener('change', function () {
        fetchEpisodes(this.value);
    });

    // Tự load mùa đầu tiên
    document.addEventListener('DOMContentLoaded', function () {
        const firstSeason = document.getElementById('season-select').value;
        fetchEpisodes(firstSeason);
    });
    </script>
    <?php
    return ob_get_clean();
}







// chuc nang
// đăng nhập-login
function custom_login_button_shortcode() {
    ob_start();

    if ( is_user_logged_in() ) {
        $current_user = wp_get_current_user();
        $avatar = get_avatar( $current_user->ID, 32 ); // Avatar user
        $profile_url = um_user_profile_url();
        $cart_url = wc_get_cart_url();

        ?>
        <div class="user-avatar-cart-wrapper">
            <!-- Avatar -->
            <a href="<?php echo esc_url($profile_url); ?>" class="custom-avatar-button" title="<?php echo esc_attr($current_user->display_name); ?>">
                <?php echo $avatar; ?>
            </a>

            <!-- Giỏ hàng -->
            <a href="<?php echo esc_url($cart_url); ?>" class="custom-cart-button" title="Gói dịch vụ Premium">
                🛒
            </a>
        </div>
        <?php

    } else {
        ?>
        <a href="<?php echo esc_url(site_url('/dang-nhap')); ?>" class="custom-login-button">
            <i class="dashicons dashicons-lock"></i> Đăng nhập
        </a>
        <?php
    }

    return ob_get_clean();
}
add_shortcode('login_button', 'custom_login_button_shortcode');



// tìm kiếm
add_shortcode('tim_kiem_phim', function() {
    ob_start();
    ?>
    <form method="get" action="<?php echo esc_url(site_url('/tim_kiem_phim/')); ?>" style="display: flex; justify-content: center; max-width: 700px; margin: auto;">
        <input type="text" name="q" id="searchInputMenu" placeholder="search..." required
            style="padding: 12px; width: 100%; flex-grow: 1; border-radius: 30px 0 0 30px; border: 1px solid #ccc;
                   background-color: #ffffff; color: #000; font-size: 16px;">
        <button type="submit"
            style="padding: 12px 24px; border: none; background: linear-gradient(to right, #00c6ff, #0072ff); color: white; font-size: 16px; border-radius: 0 30px 30px 0; cursor: pointer;">
            🔍
        </button>
    </form>
    <?php
    return ob_get_clean();
});

add_shortcode('tim_kiem_ajax_tmdb', function () {
    ob_start();
    ?>
    <div style="background: #081c24; padding: 40px 0; text-align: center;">
        <h2 style="color: #fff; margin-bottom: 20px;">Tìm kiếm thêm phim khác</h2>
        <form id="formTimKiem" onsubmit="return searchTMDB();" style="display: flex; justify-content: center; max-width: 700px; margin: auto;">
            <input type="text" id="searchInput" placeholder="Nhập tên phim..." required
                style="padding: 12px; flex-grow: 1; border-radius: 30px 0 0 30px; border: none; font-size: 16px;">
            <button type="submit"
                style="padding: 12px 24px; border: none; background: linear-gradient(to right, #00c6ff, #0072ff); color: white; font-size: 16px; border-radius: 0 30px 30px 0; cursor: pointer;">
                Tìm kiếm
            </button>
        </form>
    </div>

    <div id="ketQuaPhim" style="padding: 20px; max-width: 1000px; margin: auto;"></div>

    <script>
    // Tự động lấy từ khóa nếu có trong URL
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const keyword = urlParams.get('q');
        if (keyword) {
            document.getElementById("searchInput").value = keyword;
            searchTMDB(keyword);
        }
    });

    function searchTMDB(overrideKeyword = null) {
    event.preventDefault(); // Ngăn reload
    const keyword = overrideKeyword || document.getElementById("searchInput").value.trim();
    const resultDiv = document.getElementById("ketQuaPhim");
    if (!keyword) return;

    resultDiv.innerHTML = "<p>Đang tìm kiếm...</p>";

    const apiBase = "https://api.themoviedb.org/3/search";
    const headers = {
        'Authorization': 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiIxOTM5Y2Y1OThjNmQ2NzdhY2Q5MzkzZDNjNjY2MmNkYiIsIm5iZiI6MTc1MjQzNDExMS41MjMsInN1YiI6IjY4NzQwNWJmYTAwYzE3MTAyMWJhM2E5YSIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.yAffQ9O19vBErY8xgp8ogEnqzjYb4byfRZs9l_m6ugQ',
        'accept': 'application/json'
    };

    Promise.all([
        fetch(`${apiBase}/movie?query=${encodeURIComponent(keyword)}&language=en-US&page=1`, { headers }).then(res => res.json()),
        fetch(`${apiBase}/tv?query=${encodeURIComponent(keyword)}&language=en-US&page=1`, { headers }).then(res => res.json())
    ])
    .then(([movieData, tvData]) => {
        const results = [
            ...(movieData.results || []).map(item => ({ ...item, type: 'movie' })),
            ...(tvData.results || []).map(item => ({ ...item, type: 'tv' }))
        ];

        if (results.length === 0) {
            resultDiv.innerHTML = `<p>Không tìm thấy kết quả nào cho: <em>${keyword}</em>.</p>`;
            return;
        }

        let html = `<h2>Kết quả cho: <em>${keyword}</em></h2>`;
        html += `<div style="display: flex; flex-wrap: wrap; gap: 15px; justify-content: center;">`;

        results.forEach(item => {
            if (item.vote_average === 0) return;

            const title = item.title || item.name || 'Không có tiêu đề';
            const poster = item.poster_path
                ? `https://image.tmdb.org/t/p/w300${item.poster_path}`
                : 'https://via.placeholder.com/300x450?text=No+Image';
            const id = item.id;
            const link = item.type === 'tv'
                ? `/chi-tiet-tv-shows/?id=${id}`
                : `/chi-tiet-phim/?id=${id}`;

            html += `
                <div style="width: 200px; text-align: center;">
                    <a href="${link}">
                        <img src="${poster}" alt="${title}" style="width: 100%; border-radius: 8px;">
                    </a>
                    <p><a href="${link}" style="text-decoration: none; color: #000;">${title}</a></p>
                </div>
            `;
        });

        html += "</div>";
        resultDiv.innerHTML = html;
    })
    .catch(error => {
        console.error("Lỗi API:", error);
        resultDiv.innerHTML = "<p>Lỗi khi tìm kiếm phim. Vui lòng thử lại.</p>";
    });

    return false;
}
    </script>
    <?php
    return ob_get_clean();
});







// Thể Loại
function hien_thi_menu_the_loai() {
    global $wpdb;
    $results = $wpdb->get_results("SELECT id, name FROM wp_tmdb_genres");

    // URL tùy chỉnh
    $home_url   = home_url('/');
    $tv_url     = home_url('/phim-bo/');
    $movie_url  = home_url('/phim-le/');
    $genre_url  = '#';
    $shop_url   = home_url('/cua-hang/'); // hoặc /shop nếu bạn dùng mặc định WooCommerce

    $output = '<div class="menu-container">';
    $output .= '<div class="menu-buttons">';

    // Các nút chính
    $output .= "<a href='{$home_url}'>Trang chủ</a>";
    $output .= "<a href='{$tv_url}'>Phim Bộ</a>";
    $output .= "<a href='{$movie_url}'>Phim Lẻ</a>";

    // Dropdown Thể loại
    $output .= "<div class='dropdown-theloai'>";
    $output .= "<span class='dropdown-title'>Thể loại ▼</span>";
    $output .= '<div class="dropdown-content-theloai">';

    $i = 0;
    foreach ($results as $row) {
        if ($i % 5 === 0) {
            if ($i > 0) $output .= '</div>'; // Đóng hàng cũ
            $output .= '<div class="genre-row">'; // Mở hàng mới
        }
        $url = home_url("/danh-sach-the-loai/?genre_id={$row->id}&type=movie");
        $output .= "<a href='{$url}'>{$row->name}</a>";
        $i++;
    }
    $output .= '</div>'; // đóng dòng cuối
    $output .= '</div>'; // đóng dropdown-content-theloai
    $output .= '</div>'; // đóng dropdown-theloai

    // ✅ Thêm nút "Cửa hàng"
    $output .= "<a href='{$shop_url}' class='shop-button'>🛍 Cửa hàng</a>";

    $output .= '</div>'; // đóng menu-buttons
    $output .= '</div>'; // đóng menu-container

    return $output;
}
add_shortcode('menu_the_loai', 'hien_thi_menu_the_loai');



//phim lẻ
function danh_sach_phim_le() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    $page = isset($_GET['trang']) ? max(1, intval($_GET['trang'])) : 1;
    $per_page = 26;

    // Sử dụng endpoint đúng của TMDb cho TV Shows phổ biến
    $url = "https://api.themoviedb.org/3/tv/popular?api_key={$api_key}&language=en-US&page={$page}";

    $response = wp_remote_get($url);
    if (is_wp_error($response)) {
        return '<p>Không thể lấy dữ liệu từ TMDB.</p>';
    }

    $data = json_decode(wp_remote_retrieve_body($response));
    if (empty($data->results)) {
        return '<p>Không tìm thấy phim nào.</p>';
    }

    $results = $data->results;
    $total_pages = $data->total_pages ?? 1;

    $output = '<div class="tmdb-grid" style="display: flex; flex-wrap: wrap; gap: 20px;">';

    foreach ($results as $item) {
        $title = $item->name ?? 'Không rõ tên';
        $poster = $item->poster_path ? 'https://image.tmdb.org/t/p/w200' . $item->poster_path : '';
        $id = $item->id;
        $detail_url = home_url("/chi-tiet-tv/") . "?id={$id}";

        $vote_average = isset($item->vote_average) ? number_format($item->vote_average, 1) : 'N/A';
        $vote_count = isset($item->vote_count) ? intval($item->vote_count) : 0;
        $release_date = isset($item->first_air_date) ? date('d/m/Y', strtotime($item->first_air_date)) : 'Không rõ';

        $output .= '<div class="tmdb-item" style="width: 160px; text-align: center;">';
        $output .= '<a href="' . esc_url($detail_url) . '">';
        $output .= '<img src="' . esc_url($poster) . '" alt="' . esc_attr($title) . '" style="width: 100%; border-radius: 8px;">';
        $output .= '<p style="margin: 5px 0; font-weight: bold;">' . esc_html($title) . '</p>';
        $output .= '</a>';
        $output .= '<div class="tmdb-meta" style="font-size: 14px; color: #444;">';
        $output .= '<div>⭐ ' . esc_html($vote_average) . ' | 👤 ' . esc_html($vote_count) . '</div>';
        $output .= '<div>📅 ' . esc_html($release_date) . '</div>';
        $output .= '</div>';
        $output .= '</div>';
    }

    $output .= '</div>';

    $output .= '<div class="tmdb-pagination" style="margin-top: 20px; text-align: center;">';
    if ($page > 1) {
        $prev_url = add_query_arg(['trang' => $page - 1]);
        $output .= '<a href="' . esc_url($prev_url) . '" style="margin-right: 10px;">← Trang trước</a>';
    }
    if ($page < $total_pages) {
        $next_url = add_query_arg(['trang' => $page + 1]);
        $output .= '<a href="' . esc_url($next_url) . '">Trang tiếp →</a>';
    }
    $output .= '</div>';

    return $output;
}

add_shortcode('tat_ca_phim_le', 'danh_sach_phim_le');




// phim bộ
function hien_thi_danh_sach_phim() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb';
    $page = isset($_GET['trang']) ? max(1, intval($_GET['trang'])) : 1;
    $per_page = 26;

    $url = "https://api.themoviedb.org/3/discover/movie?api_key={$api_key}&language=en-US&page={$page}&sort_by=popularity.desc";

    $response = wp_remote_get($url);
    if (is_wp_error($response)) {
        return '<p>Không thể lấy dữ liệu từ TMDB.</p>';
    }

    $data = json_decode(wp_remote_retrieve_body($response));
    if (empty($data->results)) {
        return '<p>Không tìm thấy phim nào.</p>';
    }

    $results = $data->results;
    $total_pages = $data->total_pages ?? 1;

    // Bắt đầu HTML output
    $output = '<div class="tmdb-grid" style="display: flex; flex-wrap: wrap; gap: 20px;">';

    foreach ($results as $item) {
    $title = $item->title ?? $item->name ?? 'Không rõ tên';
    $poster = $item->poster_path ? 'https://image.tmdb.org/t/p/w200' . $item->poster_path : '';
    $id = $item->id;
    $is_movie = isset($item->title);
    $detail_url = home_url($is_movie ? "/chi-tiet-phim/" : "/chi-tiet-tv/") . "?id={$id}";

    $vote_average = isset($item->vote_average) ? number_format($item->vote_average, 1) : 'N/A';
    $vote_count = isset($item->vote_count) ? intval($item->vote_count) : 0;
    $release_date = isset($item->release_date) ? $item->release_date : ($item->first_air_date ?? '');
    $release_date = $release_date ? date('d/m/Y', strtotime($release_date)) : 'Không rõ';

    $output .= '<div class="tmdb-item" style="width: 160px; text-align: center;">';
    $output .= '<a href="' . esc_url($detail_url) . '">';
    $output .= '<img src="' . esc_url($poster) . '" alt="' . esc_attr($title) . '" style="width: 100%; border-radius: 8px;">';
    $output .= '<p style="margin: 5px 0; font-weight: bold;">' . esc_html($title) . '</p>';
    $output .= '</a>';
    $output .= '<div class="tmdb-meta" style="font-size: 14px; color: #444;">';
    $output .= '<div>⭐ ' . esc_html($vote_average) . ' | 👤 ' . esc_html($vote_count) . '</div>';
    $output .= '<div>📅 ' . esc_html($release_date) . '</div>';
    $output .= '</div>';
    $output .= '</div>';
}

    $output .= '</div>';

    // Phân trang
    $output .= '<div class="tmdb-pagination" style="margin-top: 20px; text-align: center;">';
    if ($page > 1) {
        $prev_url = add_query_arg(['trang' => $page - 1]);
        $output .= '<a href="' . esc_url($prev_url) . '" style="margin-right: 10px;">← Trang trước</a>';
    }
    if ($page < $total_pages) {
        $next_url = add_query_arg(['trang' => $page + 1]);
        $output .= '<a href="' . esc_url($next_url) . '">Trang tiếp →</a>';
    }
    $output .= '</div>';

    return $output;
}

add_shortcode('tat_ca_phim', 'hien_thi_danh_sach_phim');



// hiển thị phim theo thể loại
function hien_thi_phim_theo_the_loai() {
    $api_key = '1939cf598c6d677acd9393d3c6662cdb'; 
    $genre_id = isset($_GET['genre_id']) ? intval($_GET['genre_id']) : 0;
    $type = isset($_GET['type']) ? $_GET['type'] : 'movie';
    $page = isset($_GET['trang']) ? max(1, intval($_GET['trang'])) : 1;

    if (!$genre_id) {
        return '<p>Vui lòng chọn thể loại.</p>';
    }

    $results = [];
    $total_pages = 1;

    if ($type === 'all') {
        // Lấy cả movie và tv
        $movie_url = "https://api.themoviedb.org/3/discover/movie?api_key={$api_key}&language=en-US&with_genres={$genre_id}&page={$page}";
        $tv_url = "https://api.themoviedb.org/3/discover/tv?api_key={$api_key}&language=en-US&with_genres={$genre_id}&page={$page}";

        $movie_response = wp_remote_get($movie_url);
        $tv_response = wp_remote_get($tv_url);

        $movie_data = json_decode(wp_remote_retrieve_body($movie_response));
        $tv_data = json_decode(wp_remote_retrieve_body($tv_response));

        $results = array_merge($movie_data->results ?? [], $tv_data->results ?? []);
        $total_pages = max($movie_data->total_pages ?? 1, $tv_data->total_pages ?? 1);
    } else {
        $url = "https://api.themoviedb.org/3/discover/{$type}?api_key={$api_key}&language=en-US&with_genres={$genre_id}&page={$page}";
        $response = wp_remote_get($url);
        $data = json_decode(wp_remote_retrieve_body($response));
        $results = $data->results ?? [];
        $total_pages = $data->total_pages ?? 1;
    }

    if (empty($results)) {
        return '<p>Không tìm thấy phim nào.</p>';
    }

    // Render phim
    $output = '<div class="tmdb-grid">';
    foreach ($results as $item) {
    $title = $item->title ?? $item->name ?? 'Không rõ tên';
    $poster = $item->poster_path ? 'https://image.tmdb.org/t/p/w200' . $item->poster_path : '';
    $id = $item->id;
    $is_movie = isset($item->title);
    $detail_url = home_url($is_movie ? "/chi-tiet-phim/" : "/chi-tiet-tv/") . "?id={$id}";

    $vote_average = isset($item->vote_average) ? number_format($item->vote_average, 1) : 'N/A';
    $vote_count = isset($item->vote_count) ? intval($item->vote_count) : 0;
    $release_date = isset($item->release_date) ? $item->release_date : ($item->first_air_date ?? '');
    $release_date = $release_date ? date('d/m/Y', strtotime($release_date)) : 'Không rõ';

    $output .= '<div class="tmdb-item" style="width: 160px; text-align: center;">';
    $output .= '<a href="' . esc_url($detail_url) . '">';
    $output .= '<img src="' . esc_url($poster) . '" alt="' . esc_attr($title) . '" style="width: 100%; border-radius: 8px;">';
    $output .= '<p style="margin: 5px 0; font-weight: bold;">' . esc_html($title) . '</p>';
    $output .= '</a>';
    $output .= '<div class="tmdb-meta" style="font-size: 14px; color: #444;">';
    $output .= '<div>⭐ ' . esc_html($vote_average) . '|👤 ' . esc_html($vote_count) . '</div>';
    $output .= '<div>📅 ' . esc_html($release_date) . '</div>';
    $output .= '</div>';
    $output .= '</div>';
}

    $output .= '</div>';

    // Phân trang
    $output .= '<div class="tmdb-pagination">';
    if ($page > 1) {
        $prev_url = add_query_arg(['genre_id' => $genre_id, 'type' => $type, 'trang' => $page - 1]);
        $output .= '<a href="' . esc_url($prev_url) . '">← Trang trước</a>';
    }
    if ($page < $total_pages) {
        $next_url = add_query_arg(['genre_id' => $genre_id, 'type' => $type, 'trang' => $page + 1]);
        $output .= '<a href="' . esc_url($next_url) . '">Trang tiếp →</a>';
    }
    $output .= '</div>';

    return $output;
}

add_shortcode('hien_thi_phim', 'hien_thi_phim_theo_the_loai');

















// css
add_action('wp_head', 'phim_slider_css');
function phim_slider_css() {
    echo '<style>
/* ===== KHUNG SLIDER PHIM ===== */
.phim-slider-wrapper, .tv-slider-wrapper {
    overflow-x: auto;
    white-space: nowrap;
    padding: 20px;
    background: #f9f9f9;
}
.phim-slider, .tv-slider {
    display: inline-flex;
    gap: 16px;
}

/* ===== MỖI PHIM ===== */
.phim-item, .tv-item {
    width: 160px;
    background: #fff;
    border-radius: 8px;
    padding: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    flex-shrink: 0;
    text-align: center;
    box-sizing: border-box;
}

/* ===== ẢNH PHIM ===== */
.phim-item img, .tv-item img {
    width: 100%;
    height: 225px;
    object-fit: cover;
    border-radius: 6px;
}

/* ===== TIÊU ĐỀ ===== */
.phim-title, .tv-title {
    font-weight: bold;
    font-size: 14px;
    line-height: 1.3em;
    height: 2.6em;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: normal;
    margin: 8px 0 4px;
}

/* ===== THÔNG TIN PHỤ ===== */
.phim-info, .tv-info {
    font-size: 13px;
    color: #555;
    line-height: 1.3;
    white-space: normal;
}

.phim-info span, .tv-info span {
    display: block;
    margin-bottom: 2px;
}

/* ===== FORM TÌM KIẾM ===== */
form input[type="text"] {
    padding: 6px;
    width: 200px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

form button {
    padding: 6px 12px;
    border: none;
    background-color: #0073aa;
    color: #fff;
    border-radius: 4px;
    cursor: pointer;
}

/* ===== DANH SÁCH PHIM LINH HOẠT (GRID) ===== */
.phim-list {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

/*===== MENU THỂ LOẠI =====*/
.menu-container {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

    .menu-buttons {
        display: flex;
        gap: 15px;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .menu-buttons > a {
        background-color: #1d1d1d;
        color: white;
        padding: 10px 18px;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background-color 0.3s;
    }

    .menu-buttons > a:hover {
        background-color: #333;
    }

    .dropdown-theloai {
        position: relative;
        display: inline-block;
    }

    .dropdown-title {
        background-color: #1d1d1d;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        display: inline-block;
    }

    .dropdown-content-theloai {
        display: none;
        position: absolute;
        background-color: #fff;
        padding: 12px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        z-index: 1000;
        min-width: 350px;
    }

    .dropdown-theloai:hover .dropdown-content-theloai {
        display: block;
    }

    .genre-row {
        display: flex;
        flex-wrap: nowrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .genre-row a {
        flex: 1;
        background-color: #f0f0f0;
        text-align: center;
        padding: 8px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        color: #333;
        border: 1px solid #ccc;
    }

    .genre-row a:hover {
        background-color: #e0e0e0;
}

    .tmdb-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .tmdb-item img {
        width: 100%;
        border-radius: 6px;
    }
    .tmdb-item p {
        text-align: center;
        font-size: 14px;
        margin-top: 5px;
    }
    .tmdb-pagination {
        margin-top: 20px;
        text-align: center;
    }
    .tmdb-pagination a {
        margin: 0 10px;
        text-decoration: none;
        padding: 8px 16px;
        background: #1d1d1d;
        color: white;
        border-radius: 4px;
    }
/*===== LOGIN =====*/
.custom-login-button {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    color: white;
    padding: 10px 20px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 500;
    border: none;
    height: 40px; /* giống thanh tìm kiếm */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: background 0.3s ease;
}

.custom-login-button:hover {
    background-color: #0094d4;
}

.custom-login-button i {
    margin-right: 5px;
}

.custom-avatar-button img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #00c6ff;
    transition: opacity 0.2s;
}

.custom-avatar-button img:hover {
    opacity: 0.8;
}
/*===== MuaHang =====*/
.custom-cart-button {
    margin-left: 12px;
    font-size: 22px;
    color: #0073aa;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid #00c6ff;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    text-decoration: none;
    transition: background 0.3s ease, color 0.3s ease;
}

.custom-cart-button:hover {
    background-color: #00c6ff;
    color: white;
}

    </style>';
}