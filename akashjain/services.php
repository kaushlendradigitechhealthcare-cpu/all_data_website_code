<?php
$pageTitle = 'Kidney Treatment Services | NephroCare';
$pageDesc  = "Explore NephroCare's kidney care services, from chronic kidney disease management to dialysis and kidney stone treatment, led by Dr. Akash Jain.";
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
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our services</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Services</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- page Services Start -->
    <style>
        /* ============================================================
   Services page - new card design
   Paste at the VERY END of css/style.css (after everything else)
   Layout: photo on top, white content area below
   ============================================================ */

.page-services .service-item,
.page-services .service-item.has-bg{
	position: relative;
	display: flex;
	flex-direction: column;
	gap: 12px;
	min-height: 0;
	height: calc(100% - 30px);
	margin-bottom: 30px;
	padding: 240px 24px 24px;          /* 240px = photo area height */
	background-color: var(--white-color);
	background-repeat: no-repeat;
	background-position: top center;
	background-size: 100% 220px !important;   /* photo stays on the top part only */
	border: 1px solid var(--divider-color);
	border-radius: 20px;
	box-shadow: 0 8px 25px rgba(0, 54, 111, 0.08);
	overflow: hidden;
	transition: transform .35s ease, box-shadow .35s ease;
}

/* accent line that grows under the photo on hover */
.page-services .service-item::after{
	content: '';
	position: absolute;
	top: 220px;
	left: 0;
	width: 0;
	height: 4px;
	background: var(--accent-color);
	transition: width .4s ease;
}

.page-services .service-item:hover{
	transform: translateY(-8px);
	box-shadow: 0 18px 40px rgba(0, 54, 111, 0.16);
}

.page-services .service-item:hover::after{
	width: 100%;
}

/* remove the old dark gradient overlay */
.page-services .service-item.has-bg .service-item-body::before{
	display: none !important;
}

/* ---- small category label (top line of the old card) ---- */
.page-services .service-item-tag ul{
	display: flex;
	flex-wrap: wrap;
	gap: 8px;
	list-style: none;
	margin: 0;
	padding: 0;
}

.page-services .service-item-tag ul li a,
.page-services .service-item-tag a,
.page-services .service-item-tag span{
	display: inline-block;
	font-size: 12px;
	font-weight: 600;
	line-height: 1;
	letter-spacing: .3px;
	text-transform: uppercase;
	color: var(--accent-color) !important;
	background: rgba(0, 142, 126, 0.10);
	border: none !important;
	border-radius: 100px;
	padding: 7px 12px;
}

/* ---- title + text: always dark & readable ---- */
.page-services .service-item.has-bg .service-item-content h2,
.page-services .service-item .service-item-content h2,
.page-services .service-item-title h3{
	font-size: 22px;
	line-height: 1.3em;
	color: var(--primary-color);
	margin: 0;
	transition: color .3s ease;
}

.page-services .service-item:hover .service-item-content h2,
.page-services .service-item:hover .service-item-title h3{
	color: var(--accent-color);
}

.page-services .service-item.has-bg .service-item-content p,
.page-services .service-item .service-item-content p{
	font-size: 15px;
	line-height: 1.6em;
	color: var(--text-color);
	border-top: none;
	margin: 10px 0 0;
	display: -webkit-box;
	-webkit-line-clamp: 3;
	-webkit-box-orient: vertical;
	overflow: hidden;
}

/* ---- round arrow button ---- */
.page-services .service-item-btn{
	margin-left: auto;
}

.page-services .service-item-btn a,
.page-services .service-item-btn{
	width: 42px;
	height: 42px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	background: var(--accent-color);
	border: none;
	transition: transform .35s ease, background .35s ease;
}

.page-services .service-item-btn img{
	width: 12px;
	filter: brightness(0) invert(1);
}

.page-services .service-item:hover .service-item-btn{
	background: var(--primary-color);
	transform: rotate(45deg);
}

/* ---- responsive ---- */
@media (max-width: 767px){
	.page-services .service-item,
	.page-services .service-item.has-bg{
		padding: 210px 18px 20px;
		background-size: 100% 190px !important;
	}
	.page-services .service-item::after{
		top: 190px;
	}
	.page-services .service-item.has-bg .service-item-content h2{
		font-size: 19px;
	}
}
    </style>
    <div class="page-services">
        <div class="container">
            <div class="row" id="services-cards-row">
                <div class="col-12"><p style="text-align:center;padding:40px 0;">Loading services...</p></div>
            </div>
        </div>
    </div>
    <!-- page Services End -->

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '<script src="js/dynamic-services.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>
