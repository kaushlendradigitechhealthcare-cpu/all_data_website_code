<?php
$pageTitle = 'Kidney Health Blog | NephroCare';
$pageDesc  = 'Read kidney health tips, early warning signs, diet advice and treatment guides from nephrologist Dr. Akash Jain.';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our blog</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

<style>
/* ===== Blog section spacing (no margin, only 20px top & bottom) ===== */
.page-blog,
.our-blog{
    margin: 0 !important;
    padding: 20px 0 !important;
}

/* ===== Blog cards: WHITE design (applies to every .post-item) ===== */
.post-item{
    position: relative;
    display: flex !important;
    flex-direction: column;
    height: calc(100% - 24px);
    margin-bottom: 24px;
    background: #ffffff !important;       /* no black */
    background-color: #ffffff !important;
    border: 1px solid rgba(0, 54, 111, .10);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    transition: transform .35s ease, box-shadow .35s ease;
}
.post-item:hover{
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0, 54, 111, .16);
}
.post-item::before{ display: none !important; }
.post-item::after{
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 4px;
    background: #008e7e;
    transition: width .4s ease;
}
.post-item:hover::after{ width: 100%; }

/* ---- Image: no dark/navy strip ---- */
.post-item .post-featured-image{
    position: relative;
    background: #ffffff !important;
    background-color: #ffffff !important;
    overflow: hidden;
}
.post-item .post-featured-image a{
    display: block;
    cursor: pointer;
}
.post-item .post-featured-image figure{
    display: block;
    margin: 0;
    background: #ffffff !important;
}
.post-item .post-featured-image figure::before,
.post-item .post-featured-image figure::after{ display: none !important; }
.post-item .post-featured-image figure img{
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 2 / 1 !important;
    object-fit: cover !important;
    transition: transform .6s ease;
}
.post-item:hover .post-featured-image img{
    transform: scale(1.05);
}

/* ---- Text area: white background, dark text ---- */
.post-item .post-item-body{
    position: static !important;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #ffffff !important;
    padding: 22px 24px 24px !important;
}
.post-item .post-item-content h2{
    margin: 0;
    font-size: 20px;
    line-height: 1.4em;
    font-weight: 600;
    color: #0b2a4a !important;
    transition: color .3s ease;
}
.post-item .post-item-content h2 a{
    color: inherit !important;
}
.post-item:hover .post-item-content h2{
    color: #008e7e !important;
}

/* ---- Read more: teal link with round arrow ---- */
.post-item .post-item-btn{
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid rgba(0, 54, 111, .12) !important;
}
.post-item .post-item-btn .readmore-btn{
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding-right: 0;
    font-size: 15px;
    font-weight: 600;
    color: #008e7e !important;
    transition: gap .3s ease, color .3s ease;
}
.post-item .post-item-btn .readmore-btn::before{
    position: static;
    order: 2;
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    transform: none;
    border-radius: 50%;
    background-color: #008e7e;
    background-size: 12px auto;
    background-position: center;
    background-repeat: no-repeat;
    filter: brightness(0) invert(1);
    transition: transform .3s ease, background-color .3s ease;
}
.post-item:hover .post-item-btn .readmore-btn::before{
    transform: rotate(45deg);
    background-color: #00366f;
}
.post-item:hover .post-item-btn .readmore-btn{
    color: #00366f !important;
}

/* loading text + pagination */
.page-blog #blog-cards-row .col-12 > p{
    padding: 20px 0 !important;
    margin: 0;
}
.page-blog .page-pagination{
    margin-top: 10px;
}

@media (max-width: 767px){
    .post-item .post-item-body{ padding: 18px 18px 20px !important; }
    .post-item .post-item-content h2{ font-size: 18px; }
}
</style>

<!-- Page Blog Start -->
    <div class="page-blog">
        <div class="container">
            <div class="row" id="blog-cards-row">
                <div class="col-12"><p style="text-align:center;padding:40px 0;">Loading blog posts...</p></div>
            </div>
        </div>
    </div>
    <!-- Page Blog End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '<script src="js/dynamic-blogs.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>
