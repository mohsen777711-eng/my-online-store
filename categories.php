<?php include 'header.php'; ?>

<section class="categories-page">
    <div class="container">
        <a href="index.php" class="back-link">← العودة للصفحة الرئيسية</a>
        <h1 class="page-title">فئات المنتجات</h1>
        <p class="page-subtitle">اختر الفئة التي تريد تصفح منتجاتها</p>
        
        <div class="category-grid">
            <a href="products.php?category=electronics" class="category-link">
                <div class="category-card">
                    <div class="category-img" style="background-image: url('https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="category-content">
                        <h3>الإلكترونيات</h3>
                        <p>أحدث الأجهزة الإلكترونية والهواتف الذكية</p>
                        <span class="category-count">2 منتج</span>
                    </div>
                </div>
            </a>
            
            <a href="products.php?category=clothing" class="category-link">
                <div class="category-card">
                    <div class="category-img" style="background-image: url('https://images.unsplash.com/photo-1499336315816-097655dcfbda?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="category-content">
                        <h3>الملابس</h3>
                        <p>أحدث صيحات الموضة للرجال والنساء</p>
                        <span class="category-count">2 منتج</span>
                    </div>
                </div>
            </a>
            
            <a href="products.php?category=furniture" class="category-link">
                <div class="category-card">
                    <div class="category-img" style="background-image: url('https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="category-content">
                        <h3>الأثاث</h3>
                        <p>أثاث منزلي ومكتبي عالي الجودة</p>
                        <span class="category-count">2 منتج</span>
                    </div>
                </div>
            </a>
            
            <a href="products.php?category=sports" class="category-link">
                <div class="category-card">
                    <div class="category-img" style="background-image: url('https://images.unsplash.com/photo-1607083206968-13611e3d76db?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                    <div class="category-content">
                        <h3>الرياضة</h3>
                        <p>معدات رياضية وملابس للأنشطة المختلفة</p>
                        <span class="category-count">2 منتج</span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>