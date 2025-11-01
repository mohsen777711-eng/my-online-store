<?php 
include 'header.php';
// منع تضمين الملفات أكثر من مرة
if (!function_exists('isLoggedIn')) {
    include 'header.php';
}


// الحصول على الفئة من الرابط
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';

// عناوين الصفحة الديناميكية
$page_titles = [
    'all' => 'جميع المنتجات',
    'electronics' => 'منتجات الإلكترونيات',
    'clothing' => 'منتجات الملابس',
    'furniture' => 'منتجات الأثاث',
    'sports' => 'منتجات الرياضة'
];

$page_subtitles = [
    'all' => 'اكتشف مجموعة منتجاتنا المميزة من جميع الفئات',
    'electronics' => 'أحدث الأجهزة الإلكترونية والهواتف الذكية',
    'clothing' => 'أحدث صيحات الموضة للرجال والنساء',
    'furniture' => 'أثاث منزلي ومكتبي عالي الجودة',
    'sports' => 'معدات رياضية وملابس للأنشطة المختلفة'
];

$page_title = $page_titles[$selected_category] ?? 'جميع المنتجات';
$page_subtitle = $page_subtitles[$selected_category] ?? 'اكتشف مجموعة منتجاتنا المميزة';
?>

<section class="products-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <?php if ($selected_category !== 'all'): ?>
                <a href="categories.php">الفئات</a> /
            <?php endif; ?>
            <span><?php echo $page_title; ?></span>
        </div>
        
        <h1 class="page-title"><?php echo $page_title; ?></h1>
        <p class="page-subtitle"><?php echo $page_subtitle; ?></p>
        
        <!-- فلتر الفئات -->
        <div class="category-filter">
            <a href="products.php" class="filter-btn <?php echo $selected_category === 'all' ? 'active' : ''; ?>">الكل</a>
            <a href="products.php?category=electronics" class="filter-btn <?php echo $selected_category === 'electronics' ? 'active' : ''; ?>">الإلكترونيات</a>
            <a href="products.php?category=clothing" class="filter-btn <?php echo $selected_category === 'clothing' ? 'active' : ''; ?>">الملابس</a>
            <a href="products.php?category=furniture" class="filter-btn <?php echo $selected_category === 'furniture' ? 'active' : ''; ?>">الأثاث</a>
            <a href="products.php?category=sports" class="filter-btn <?php echo $selected_category === 'sports' ? 'active' : ''; ?>">الرياضة</a>
        </div>
        
        <div class="products-grid">
            <!-- الإلكترونيات -->
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'electronics' ? '' : 'hidden'; ?>" 
                 data-category="electronics">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الإلكترونيات</span>
                    <h3>هاتف ذكي متطور</h3>
                    <p class="product-description">هاتف ذكي بمواصفات عالية وكاميرا متميزة</p>
                    <p class="product-price">599 ريال</p>
                    
                    <!-- خيارات اللون -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>اللون:</label>
                            <div class="color-options">
                                <input type="radio" name="color_prod_001" id="color_prod_001_black" value="أسود" class="color-radio" data-product-id="prod_001">
                                <label for="color_prod_001_black" class="color-option black" title="أسود"></label>
                                
                                <input type="radio" name="color_prod_001" id="color_prod_001_blue" value="أزرق" class="color-radio" data-product-id="prod_001">
                                <label for="color_prod_001_blue" class="color-option blue" title="أزرق"></label>
                                
                                <input type="radio" name="color_prod_001" id="color_prod_001_white" value="أبيض" class="color-radio" data-product-id="prod_001">
                                <label for="color_prod_001_white" class="color-option white" title="أبيض"></label>
                            </div>
                        </div>
                        
                        <!-- خيارات التخزين -->
                        <div class="option-group">
                            <label>السعة:</label>
                            <div class="size-options">
                                <input type="radio" name="size_prod_001" id="size_prod_001_128" value="128 جيجا" class="size-radio" data-product-id="prod_001">
                                <label for="size_prod_001_128" class="size-option">128 جيجا</label>
                                
                                <input type="radio" name="size_prod_001" id="size_prod_001_256" value="256 جيجا" class="size-radio" data-product-id="prod_001">
                                <label for="size_prod_001_256" class="size-option">256 جيجا</label>
                                
                                <input type="radio" name="size_prod_001" id="size_prod_001_512" value="512 جيجا" class="size-radio" data-product-id="prod_001">
                                <label for="size_prod_001_512" class="size-option">512 جيجا</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_001"
                                data-product-name="هاتف ذكي متطور"
                                data-product-price="599"
                                data-product-image="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر المواصفات أولاً
                        </button>
                        <div class="selection-required">يجب اختيار اللون والسعة</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'electronics' ? '' : 'hidden'; ?>" 
                 data-category="electronics">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الإلكترونيات</span>
                    <h3>سماعات لاسلكية</h3>
                    <p class="product-description">سماعات لاسلكية بتقنية إلغاء الضوضاء</p>
                    <p class="product-price">199 ريال</p>
                    
                    <!-- خيارات اللون -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>اللون:</label>
                            <div class="color-options">
                                <input type="radio" name="color_prod_002" id="color_prod_002_black" value="أسود" class="color-radio" data-product-id="prod_002">
                                <label for="color_prod_002_black" class="color-option black" title="أسود"></label>
                                
                                <input type="radio" name="color_prod_002" id="color_prod_002_white" value="أبيض" class="color-radio" data-product-id="prod_002">
                                <label for="color_prod_002_white" class="color-option white" title="أبيض"></label>
                                
                                <input type="radio" name="color_prod_002" id="color_prod_002_blue" value="أزرق" class="color-radio" data-product-id="prod_002">
                                <label for="color_prod_002_blue" class="color-option blue" title="أزرق"></label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_002"
                                data-product-name="سماعات لاسلكية"
                                data-product-price="199"
                                data-product-image="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر اللون أولاً
                        </button>
                        <div class="selection-required">يجب اختيار اللون</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- الملابس -->
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'clothing' ? '' : 'hidden'; ?>" 
                 data-category="clothing">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الملابس</span>
                    <h3>تيشيرت قطني</h3>
                    <p class="product-description">تيشيرت قطني مريح ومناسب لجميع المناسبات</p>
                    <p class="product-price">49 ريال</p>
                    
                    <!-- خيارات اللون -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>اللون:</label>
                            <div class="color-options">
                                <input type="radio" name="color_prod_003" id="color_prod_003_white" value="أبيض" class="color-radio" data-product-id="prod_003">
                                <label for="color_prod_003_white" class="color-option white" title="أبيض"></label>
                                
                                <input type="radio" name="color_prod_003" id="color_prod_003_black" value="أسود" class="color-radio" data-product-id="prod_003">
                                <label for="color_prod_003_black" class="color-option black" title="أسود"></label>
                                
                                <input type="radio" name="color_prod_003" id="color_prod_003_gray" value="رمادي" class="color-radio" data-product-id="prod_003">
                                <label for="color_prod_003_gray" class="color-option gray" title="رمادي"></label>
                            </div>
                        </div>
                        
                        <!-- خيارات المقاس -->
                        <div class="option-group">
                            <label>المقاس:</label>
                            <div class="size-options">
                                <input type="radio" name="size_prod_003" id="size_prod_003_s" value="S" class="size-radio" data-product-id="prod_003">
                                <label for="size_prod_003_s" class="size-option">S</label>
                                
                                <input type="radio" name="size_prod_003" id="size_prod_003_m" value="M" class="size-radio" data-product-id="prod_003">
                                <label for="size_prod_003_m" class="size-option">M</label>
                                
                                <input type="radio" name="size_prod_003" id="size_prod_003_l" value="L" class="size-radio" data-product-id="prod_003">
                                <label for="size_prod_003_l" class="size-option">L</label>
                                
                                <input type="radio" name="size_prod_003" id="size_prod_003_xl" value="XL" class="size-radio" data-product-id="prod_003">
                                <label for="size_prod_003_xl" class="size-option">XL</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_003"
                                data-product-name="تيشيرت قطني"
                                data-product-price="49"
                                data-product-image="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر المواصفات أولاً
                        </button>
                        <div class="selection-required">يجب اختيار اللون والمقاس</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'clothing' ? '' : 'hidden'; ?>" 
                 data-category="clothing">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الملابس</span>
                    <h3>جينز أزرق</h3>
                    <p class="product-description">جينز أزرق عالي الجودة ومقاسات متنوعة</p>
                    <p class="product-price">129 ريال</p>
                    
                    <!-- خيارات المقاس -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>المقاس:</label>
                            <div class="size-options">
                                <input type="radio" name="size_prod_004" id="size_prod_004_28" value="28" class="size-radio" data-product-id="prod_004">
                                <label for="size_prod_004_28" class="size-option">28</label>
                                
                                <input type="radio" name="size_prod_004" id="size_prod_004_30" value="30" class="size-radio" data-product-id="prod_004">
                                <label for="size_prod_004_30" class="size-option">30</label>
                                
                                <input type="radio" name="size_prod_004" id="size_prod_004_32" value="32" class="size-radio" data-product-id="prod_004">
                                <label for="size_prod_004_32" class="size-option">32</label>
                                
                                <input type="radio" name="size_prod_004" id="size_prod_004_34" value="34" class="size-radio" data-product-id="prod_004">
                                <label for="size_prod_004_34" class="size-option">34</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_004"
                                data-product-name="جينز أزرق"
                                data-product-price="129"
                                data-product-image="https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر المقاس أولاً
                        </button>
                        <div class="selection-required">يجب اختيار المقاس</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- الأثاث -->
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'furniture' ? '' : 'hidden'; ?>" 
                 data-category="furniture">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الأثاث</span>
                    <h3>أريكة جلدية</h3>
                    <p class="product-description">أريكة جلدية فاخرة ومريحة للغرفة المعيشة</p>
                    <p class="product-price">899 ريال</p>
                    
                    <!-- خيارات اللون -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>اللون:</label>
                            <div class="color-options">
                                <input type="radio" name="color_prod_005" id="color_prod_005_black" value="أسود" class="color-radio" data-product-id="prod_005">
                                <label for="color_prod_005_black" class="color-option black" title="أسود"></label>
                                
                                <input type="radio" name="color_prod_005" id="color_prod_005_brown" value="بني" class="color-radio" data-product-id="prod_005">
                                <label for="color_prod_005_brown" class="color-option" style="background: #8B4513;" title="بني"></label>
                                
                                <input type="radio" name="color_prod_005" id="color_prod_005_gray" value="رمادي" class="color-radio" data-product-id="prod_005">
                                <label for="color_prod_005_gray" class="color-option gray" title="رمادي"></label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_005"
                                data-product-name="أريكة جلدية"
                                data-product-price="899"
                                data-product-image="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر اللون أولاً
                        </button>
                        <div class="selection-required">يجب اختيار اللون</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'furniture' ? '' : 'hidden'; ?>" 
                 data-category="furniture">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1503602642458-232111445657?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الأثاث</span>
                    <h3>طاولة قهوة</h3>
                    <p class="product-description">طاولة قهوة خشبية أنيقة بتصميم عصري</p>
                    <p class="product-price">199 ريال</p>
                    
                    <!-- خيارات الخشب -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>نوع الخشب:</label>
                            <div class="size-options">
                                <input type="radio" name="wood_prod_006" id="wood_prod_006_oak" value="بلوط" class="size-radio" data-product-id="prod_006">
                                <label for="wood_prod_006_oak" class="size-option">بلوط</label>
                                
                                <input type="radio" name="wood_prod_006" id="wood_prod_006_walnut" value="جوز" class="size-radio" data-product-id="prod_006">
                                <label for="wood_prod_006_walnut" class="size-option">جوز</label>
                                
                                <input type="radio" name="wood_prod_006" id="wood_prod_006_pine" value="صنوبر" class="size-radio" data-product-id="prod_006">
                                <label for="wood_prod_006_pine" class="size-option">صنوبر</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_006"
                                data-product-name="طاولة قهوة"
                                data-product-price="199"
                                data-product-image="https://images.unsplash.com/photo-1503602642458-232111445657?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر نوع الخشب أولاً
                        </button>
                        <div class="selection-required">يجب اختيار نوع الخشب</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- الرياضة -->
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'sports' ? '' : 'hidden'; ?>" 
                 data-category="sports">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1536922246289-88c42f957773?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الرياضة</span>
                    <h3>كرة قدم</h3>
                    <p class="product-description">كرة قدم رسمية عالية الجودة للمحترفين</p>
                    <p class="product-price">39 ريال</p>
                    
                    <!-- خيارات الحجم -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>الحجم:</label>
                            <div class="size-options">
                                <input type="radio" name="size_prod_007" id="size_prod_007_3" value="الحجم 3" class="size-radio" data-product-id="prod_007">
                                <label for="size_prod_007_3" class="size-option">3</label>
                                
                                <input type="radio" name="size_prod_007" id="size_prod_007_4" value="الحجم 4" class="size-radio" data-product-id="prod_007">
                                <label for="size_prod_007_4" class="size-option">4</label>
                                
                                <input type="radio" name="size_prod_007" id="size_prod_007_5" value="الحجم 5" class="size-radio" data-product-id="prod_007">
                                <label for="size_prod_007_5" class="size-option">5</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_007"
                                data-product-name="كرة قدم"
                                data-product-price="39"
                                data-product-image="https://images.unsplash.com/photo-1536922246289-88c42f957773?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر الحجم أولاً
                        </button>
                        <div class="selection-required">يجب اختيار الحجم</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-card <?php echo $selected_category === 'all' || $selected_category === 'sports' ? '' : 'hidden'; ?>" 
                 data-category="sports">
                <div class="product-img" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60');"></div>
                <div class="product-content">
                    <span class="product-category">الرياضة</span>
                    <h3>أحذية رياضية</h3>
                    <p class="product-description">أحذية رياضية مريحة ومناسبة للجري والتمارين</p>
                    <p class="product-price">129 ريال</p>
                    
                    <!-- خيارات المقاس -->
                    <div class="product-options">
                        <div class="option-group">
                            <label>المقاس:</label>
                            <div class="size-options">
                                <input type="radio" name="size_prod_008" id="size_prod_008_40" value="40" class="size-radio" data-product-id="prod_008">
                                <label for="size_prod_008_40" class="size-option">40</label>
                                
                                <input type="radio" name="size_prod_008" id="size_prod_008_41" value="41" class="size-radio" data-product-id="prod_008">
                                <label for="size_prod_008_41" class="size-option">41</label>
                                
                                <input type="radio" name="size_prod_008" id="size_prod_008_42" value="42" class="size-radio" data-product-id="prod_008">
                                <label for="size_prod_008_42" class="size-option">42</label>
                                
                                <input type="radio" name="size_prod_008" id="size_prod_008_43" value="43" class="size-radio" data-product-id="prod_008">
                                <label for="size_prod_008_43" class="size-option">43</label>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn add-to-cart-btn disabled" 
                                data-product-id="prod_008"
                                data-product-name="أحذية رياضية"
                                data-product-price="129"
                                data-product-image="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60"
                                disabled>
                            اختر المقاس أولاً
                        </button>
                        <div class="selection-required">يجب اختيار المقاس</div>
                    <?php else: ?>
                        <a href="login.php" class="btn login-required-btn">سجل الدخول للشراء</a>
                        <div class="login-required">يجب تسجيل الدخول لإضافة المنتج إلى السلة</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- رسالة عندما لا توجد منتجات -->
        <div id="no-products-message" class="no-products-message <?php echo $selected_category === 'all' ? 'hidden' : ''; ?>">
            <div class="empty-cart">
                <div class="empty-cart-icon">🔍</div>
                <h2>لا توجد منتجات في هذه الفئة</h2>
                <p>لم نتمكن من العثور على منتجات في الفئة المحددة</p>
                <a href="products.php" class="btn">عرض جميع المنتجات</a>
            </div>
        </div>
    </div>
</section>

<!-- نافذة التنبيه -->
<div id="alert-modal" class="alert-modal">
    <div class="alert-content">
        <span class="alert-close">&times;</span>
        <div class="alert-icon">✅</div>
        <h3 class="alert-title">تمت الإضافة</h3>
        <p class="alert-message">تمت إضافة المنتج إلى عربة التسوق بنجاح</p>
    </div>
</div>

<!-- نافذة تسجيل الدخول -->
<div id="login-modal" class="alert-modal">
    <div class="alert-content">
        <span class="alert-close">&times;</span>
        <div class="alert-icon">🔒</div>
        <h3 class="alert-title">يجب تسجيل الدخول</h3>
        <p class="alert-message">يجب تسجيل الدخول أولاً لإضافة المنتجات إلى عربة التسوق</p>
        <div class="alert-actions">
            <a href="login.php" class="btn btn-primary">تسجيل الدخول</a>
            <button class="btn btn-secondary" onclick="closeLoginModal()">إلغاء</button>
        </div>
    </div>
</div>

<script>
// كائن لتخزين اختيارات المستخدم
const userSelections = {};

// دالة لتفعيل زر الإضافة عند اكتمال الاختيارات
function updateAddToCartButton(productId) {
    const button = document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`);
    if (!button) return;
    
    const selectionRequired = button.nextElementSibling;
    
    if (userSelections[productId] && 
        ((userSelections[productId].color && userSelections[productId].size) ||
         (userSelections[productId].color && !document.querySelector(`[name="size_${productId}"]`)) ||
         (userSelections[productId].size && !document.querySelector(`[name="color_${productId}"]`)) ||
         (userSelections[productId].wood && !document.querySelector(`[name="color_${productId}"]`)))) {
        
        button.disabled = false;
        button.classList.remove('disabled');
        button.textContent = 'إضافة إلى السلة';
        if (selectionRequired) selectionRequired.style.display = 'none';
    } else {
        button.disabled = true;
        button.classList.add('disabled');
        
        // تحديد النص المناسب بناءً على الخيارات المتاحة
        const hasColor = document.querySelector(`[name="color_${productId}"]`);
        const hasSize = document.querySelector(`[name="size_${productId}"]`);
        const hasWood = document.querySelector(`[name="wood_${productId}"]`);
        
        if ((hasColor && hasSize) || (hasColor && hasWood) || (hasSize && hasWood)) {
            button.textContent = 'اختر المواصفات أولاً';
        } else if (hasColor) {
            button.textContent = 'اختر اللون أولاً';
        } else if (hasSize) {
            button.textContent = 'اختر المقاس أولاً';
        } else if (hasWood) {
            button.textContent = 'اختر نوع الخشب أولاً';
        }
        
        if (selectionRequired) selectionRequired.style.display = 'block';
    }
}

// JavaScript لإدارة إضافة المنتجات إلى العربة
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    const alertModal = document.getElementById('alert-modal');
    const loginModal = document.getElementById('login-modal');
    const alertClose = document.querySelectorAll('.alert-close');
    const cartCount = document.getElementById('cart-count');
    
    // تحديث رسالة عدم وجود منتجات بناءً على الفئة المحددة
    function updateNoProductsMessage() {
        const noProductsMessage = document.getElementById('no-products-message');
        const visibleProducts = document.querySelectorAll('.product-card:not(.hidden)').length;
        
        if (visibleProducts === 0) {
            noProductsMessage.classList.remove('hidden');
        } else {
            noProductsMessage.classList.add('hidden');
        }
    }
    
    // تحديث الرسالة عند تحميل الصفحة
    updateNoProductsMessage();
    
    // إضافة أحداث لخيارات الألوان
    document.querySelectorAll('.color-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            if (!userSelections[productId]) {
                userSelections[productId] = {};
            }
            userSelections[productId].color = this.value;
            updateAddToCartButton(productId);
        });
    });
    
    // إضافة أحداث لخيارات المقاسات
    document.querySelectorAll('.size-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            if (!userSelections[productId]) {
                userSelections[productId] = {};
            }
            userSelections[productId].size = this.value;
            updateAddToCartButton(productId);
        });
    });
    
    // إضافة أحداث لخيارات الخشب
    document.querySelectorAll('[name^="wood_"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            if (!userSelections[productId]) {
                userSelections[productId] = {};
            }
            userSelections[productId].wood = this.value;
            updateAddToCartButton(productId);
        });
    });
    
    // إضافة حدث النقر لجميع أزرار "إضافة إلى السلة"
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.disabled) return;
            
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const productPrice = this.getAttribute('data-product-price');
            const productImage = this.getAttribute('data-product-image');
            const selectedColor = userSelections[productId]?.color || 'غير محدد';
            const selectedSize = userSelections[productId]?.size || 'غير محدد';
            const selectedWood = userSelections[productId]?.wood || 'غير محدد';
            
            // إرسال طلب AJAX لإضافة المنتج إلى العربة
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${encodeURIComponent(productId)}&product_name=${encodeURIComponent(productName)}&product_price=${encodeURIComponent(productPrice)}&product_image=${encodeURIComponent(productImage)}&product_color=${encodeURIComponent(selectedColor)}&product_size=${encodeURIComponent(selectedSize)}&product_wood=${encodeURIComponent(selectedWood)}&quantity=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // تحديث عداد العربة
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    
                    // إظهار نافذة التنبيه
                    showAlert('تمت الإضافة', 'تمت إضافة المنتج إلى عربة التسوق بنجاح', 'success');
                    
                    // تغيير نص الزر مؤقتاً
                    const originalText = this.innerHTML;
                    this.innerHTML = '✓ تمت الإضافة';
                    this.style.background = '#27ae60';
                    
                    setTimeout(() => {
                        this.innerHTML = 'إضافة إلى السلة';
                        this.style.background = '';
                    }, 2000);
                } else {
                    if (data.message === 'يجب تسجيل الدخول أولاً') {
                        showLoginModal();
                    } else {
                        showAlert('خطأ', data.message, 'error');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('خطأ', 'حدث خطأ أثناء إضافة المنتج', 'error');
            });
        });
    });
    
    // إغلاق نوافذ التنبيه
    alertClose.forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            this.closest('.alert-modal').style.display = 'none';
        });
    });
    
    // إغلاق النوافذ عند النقر خارجها
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('alert-modal')) {
            event.target.style.display = 'none';
        }
    });
    
    // دالة إظهار التنبيه
    function showAlert(title, message, type) {
        const alertTitle = alertModal.querySelector('.alert-title');
        const alertMessage = alertModal.querySelector('.alert-message');
        const alertIcon = alertModal.querySelector('.alert-icon');
        
        alertTitle.textContent = title;
        alertMessage.textContent = message;
        
        if (type === 'success') {
            alertIcon.textContent = '✅';
            alertIcon.style.color = '#27ae60';
        } else {
            alertIcon.textContent = '❌';
            alertIcon.style.color = '#e74c3c';
        }
        
        alertModal.style.display = 'flex';
        
        // إغلاق التنبيه تلقائياً بعد 3 ثوانٍ
        setTimeout(() => {
            alertModal.style.display = 'none';
        }, 3000);
    }
    
    // دالة إظهار نافذة تسجيل الدخول
    function showLoginModal() {
        loginModal.style.display = 'flex';
    }
    
    // دالة إغلاق نافذة تسجيل الدخول
    function closeLoginModal() {
        loginModal.style.display = 'none';
    }
    
    // جعل الدالة متاحة globally
    window.closeLoginModal = closeLoginModal;
});
</script>

<?php include 'footer.php'; ?>