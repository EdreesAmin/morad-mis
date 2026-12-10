-- ============================================================
-- MORAD MIS — Persian (Farsi) Demo Seed Data
-- ============================================================
-- Uses Persian names, Afghan addresses, and real province/district
-- names in Dari (fa). All currency in AFN unless otherwise noted.
-- 
-- Safe to run multiple times — uses INSERT ... ON DUPLICATE KEY
-- and NOT EXISTS guards to skip existing rows.
--
-- Usage:
--   mysql -u edrees -p'edreesamini789' -h 127.0.0.1 morad_mis < morad-mis-seed-fa.sql
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. ROLES (اگر وجود نداشته باشد)
-- ============================================================
INSERT INTO roles (name, label) VALUES
    ('super_admin', 'مدیر ارشد سیستم'),
    ('admin',       'مدیر'),
    ('manager',     'سرپرست'),
    ('employee',    'کارمند')
ON DUPLICATE KEY UPDATE label = VALUES(label);

-- ============================================================
-- 2. PROVINCES — ولایات افغانستان
-- ============================================================
INSERT INTO provinces (id, name_en, name_fa, name_ps, sort_order) VALUES
    ('KAB', 'Kabul',      'کابل',       'کابل',       1),
    ('HER', 'Herat',      'هرات',       'هرات',       2),
    ('BAL', 'Balkh',      'بلخ',        'بلخ',        3),
    ('KAN', 'Kandahar',   'قندهار',     'کندهار',     4),
    ('NAN', 'Nangarhar',  'ننگرهار',    'ننگرهار',    5),
    ('BAM', 'Bamyan',     'بامیان',     'بامیان',     6),
    ('GHA', 'Ghazni',     'غزنی',       'غزنی',       7),
    ('KUN', 'Kunduz',     'کندوز',      'کندوز',      8),
    ('TAK', 'Takhar',     'تخار',       'تخار',       9),
    ('FAR', 'Farah',      'فراه',       'فراه',      10),
    ('BAD', 'Badakhshan', 'بدخشان',     'بدخشان',    11),
    ('SAM', 'Samangan',   'سمنگان',     'سمنگان',    12),
    ('WAR', 'Wardak',     'میدان وردک', 'میدان وردک',13),
    ('LOG', 'Logar',      'لوگر',       'لوگر',      14),
    ('PAR', 'Parwan',     'پروان',      'پروان',     15)
ON DUPLICATE KEY UPDATE name_fa = VALUES(name_fa);

-- ============================================================
-- 3. DISTRICTS — ولسوالی‌ها
-- ============================================================
INSERT INTO districts (id, province_id, name_en, name_fa, name_ps) VALUES
    -- Kabul
    ('KAB-CEN', 'KAB', 'Kabul Center',      'مرکز کابل',       'د کابل مرکز'),
    ('KAB-BAG', 'KAB', 'Bagrami',           'بگرامی',          'بگرامی'),
    ('KAB-PAG', 'KAB', 'Paghman',           'پغمان',           'پغمان'),
    ('KAB-DAS', 'KAB', 'Dasht-e-Barchi',    'دشت برچی',        'دشت برچی'),
    ('KAB-KHA', 'KAB', 'Khair Khana',       'خیرخانه',         'خیرخانه'),
    ('KAB-TAI', 'KAB', 'Taimani',           'تایمنی',          'تایمنی'),
    -- Herat
    ('HER-CEN', 'HER', 'Herat Center',      'مرکز هرات',       'د هرات مرکز'),
    ('HER-INJ', 'HER', 'Injil',             'انجیل',           'انجیل'),
    ('HER-GUZ', 'HER', 'Guzara',            'گذره',            'گذره'),
    ('HER-KAR', 'HER', 'Karokh',            'کرخ',             'کرخ'),
    -- Balkh
    ('BAL-MAZ', 'BAL', 'Mazar-e-Sharif',    'مزار شریف',       'مزار شریف'),
    ('BAL-DEH', 'BAL', 'Dehdadi',           'دهدادی',          'دهدادی'),
    ('BAL-CHK', 'BAL', 'Chahar Kint',       'چهار کنت',        'چهار کنت'),
    -- Kandahar
    ('KAN-CEN', 'KAN', 'Kandahar Center',   'مرکز قندهار',     'د کندهار مرکز'),
    ('KAN-PAN', 'KAN', 'Panjwai',           'پنجوایی',         'پنجوايي'),
    ('KAN-DAN', 'KAN', 'Dand',              'دند',             'دند'),
    -- Nangarhar
    ('NAN-JAL', 'NAN', 'Jalalabad',         'جلال‌آباد',       'جلال‌آباد'),
    ('NAN-BEH', 'NAN', 'Behsud',            'بهسود',           'بهسود'),
    ('NAN-KHO', 'NAN', 'Khogyani',          'خوگیانی',         'خوګیانی'),
    -- Bamyan
    ('BAM-CEN', 'BAM', 'Bamyan Center',     'مرکز بامیان',     'د بامیان مرکز'),
    ('BAM-YAK', 'BAM', 'Yakawlang',         'یکاولنگ',         'یکاولنگ'),
    -- Ghazni
    ('GHA-CEN', 'GHA', 'Ghazni Center',     'مرکز غزنی',       'د غزنی مرکز'),
    ('GHA-AND', 'GHA', 'Andar',             'اندر',            'اندر'),
    -- Kunduz
    ('KUN-CEN', 'KUN', 'Kunduz Center',     'مرکز کندوز',      'د کندوز مرکز'),
    ('KUN-IMA', 'KUN', 'Imam Sahib',        'امام صاحب',       'امام صاحب'),
    -- Takhar
    ('TAK-CEN', 'TAK', 'Taloqan',           'تالقان',          'تالقان'),
    ('TAK-RUS', 'TAK', 'Rustaq',            'رستاق',           'رستاق'),
    -- Farah
    ('FAR-CEN', 'FAR', 'Farah Center',      'مرکز فراه',       'د فراه مرکز'),
    -- Badakhshan
    ('BAD-FAI', 'BAD', 'Faizabad',          'فیض‌آباد',        'فیض‌آباد'),
    ('BAD-KIS', 'BAD', 'Kishim',            'کشم',             'کشم'),
    -- Samangan
    ('SAM-AYB', 'SAM', 'Aybak',             'ایبک',            'ایبک'),
    -- Wardak
    ('WAR-MAI', 'WAR', 'Maidan Shar',       'میدان‌شهر',       'میدان‌شهر'),
    -- Logar
    ('LOG-CEN', 'LOG', 'Pul-e-Alam',        'پل علم',          'پل علم'),
    -- Parwan
    ('PAR-CHA', 'PAR', 'Charikar',          'چاریکار',         'چاریکار'),
    ('PAR-JAB', 'PAR', 'Jabal Saraj',       'جبل السراج',      'جبل السراج')
ON DUPLICATE KEY UPDATE name_fa = VALUES(name_fa);

-- ============================================================
-- 4. PRODUCT CATEGORIES — دسته‌بندی محصولات
-- ============================================================
INSERT INTO product_categories (name, status) VALUES
    ('پوشاک مردانه',      'active'),
    ('پوشاک زنانه',       'active'),
    ('کفش و کتانی',       'active'),
    ('لوازم الکترونیکی',  'active'),
    ('لوازم خانه',        'active'),
    ('لوازم آرایشی',      'active'),
    ('عطر و ادکلن',       'active'),
    ('اسباب‌بازی',        'active'),
    ('لوازم ورزشی',       'active'),
    ('سایر',              'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 5. EXPENSE CATEGORIES — دسته‌بندی هزینه‌ها
-- ============================================================
INSERT INTO expense_categories (name, status) VALUES
    ('اجاره محل',      'active'),
    ('برق و آب',       'active'),
    ('حقوق کارمندان',  'active'),
    ('هزینه ارسال',    'active'),
    ('تبلیغات',        'active'),
    ('خرید کالا',      'active'),
    ('اینترنت و تلفن', 'active'),
    ('سایر',           'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 6. WAREHOUSE — گدام مرکزی
-- ============================================================
INSERT INTO warehouses (name, status) VALUES ('گدام مرکزی', 'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 7. CURRENCIES — اسعار
-- ============================================================
-- (اگر جدول currencies موجود باشد)
INSERT INTO currencies (code, name, symbol, status) VALUES
    ('AFN', 'افغانی',       '؋', 'active'),
    ('USD', 'دالر امریکایی', '$', 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ============================================================
-- 8. EXCHANGE RATES — نرخ تبدیل
-- ============================================================
INSERT INTO exchange_rates (from_currency, to_currency, rate, effective_date)
VALUES ('USD', 'AFN', 70.00, CURDATE())
ON DUPLICATE KEY UPDATE rate = VALUES(rate);

-- ============================================================
-- 9. DELIVERY COMPANIES — شرکت‌های ارسال
-- ============================================================
INSERT INTO delivery_companies (name, contact_person, phone, address, description, status) VALUES
    ('شرکت ارسال سریع پامیر',
     'محمد نعیم',
     '0700111222',
     'کابل، ناحیه ۴، سرک میدان هوایی',
     'ارسال به تمام ولایات افغانستان',
     'active'),
    ('شرکت ترانسپورت نور',
     'عبدالرحیم نور',
     '0770333444',
     'کابل، ناحیه ۲، جاده میوند',
     'ارسال سریع به مناطق مرکزی',
     'active'),
    ('شرکت باربری هرات',
     'غلام‌رضا صادقی',
     '0788555666',
     'هرات، ناحیه ۳، چوک گلها',
     'متخصص ارسال غرب افغانستان',
     'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 10. DELIVERY RATES — نرخ‌های ارسال به ولایات
-- ============================================================
INSERT INTO delivery_company_rates
    (delivery_company_id, province_id, amount, currency, effective_date)
SELECT dc.id, 'KAB', 100.00, 'AFN', CURDATE()
FROM delivery_companies dc WHERE dc.name = 'شرکت ارسال سریع پامیر'
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO delivery_company_rates
    (delivery_company_id, province_id, amount, currency, effective_date)
SELECT dc.id, 'HER', 300.00, 'AFN', CURDATE()
FROM delivery_companies dc WHERE dc.name = 'شرکت ارسال سریع پامیر'
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO delivery_company_rates
    (delivery_company_id, province_id, amount, currency, effective_date)
SELECT dc.id, 'BAL', 250.00, 'AFN', CURDATE()
FROM delivery_companies dc WHERE dc.name = 'شرکت ارسال سریع پامیر'
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO delivery_company_rates
    (delivery_company_id, province_id, amount, currency, effective_date)
SELECT dc.id, 'KAN', 400.00, 'AFN', CURDATE()
FROM delivery_companies dc WHERE dc.name = 'شرکت ارسال سریع پامیر'
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

INSERT INTO delivery_company_rates
    (delivery_company_id, province_id, amount, currency, effective_date)
SELECT dc.id, 'NAN', 250.00, 'AFN', CURDATE()
FROM delivery_companies dc WHERE dc.name = 'شرکت ترانسپورت نور'
ON DUPLICATE KEY UPDATE amount = VALUES(amount);

-- ============================================================
-- 11. FACEBOOK PAGES — صفحات فیس‌بوک
-- ============================================================
INSERT INTO facebook_pages (name, url, status) VALUES
    ('موراد فروشگاه آنلاین',
     'https://facebook.com/morad.store',
     'active'),
    ('موراد استایل',
     'https://facebook.com/morad.style',
     'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 12. BUSINESS WHATSAPP — شماره‌های واتساپ تجاری
-- ============================================================
INSERT INTO business_whatsapp_accounts (label, phone_number, status) VALUES
    ('واتساپ فروش اصلی',   '+93700111222', 'active'),
    ('واتساپ پشتیبانی',    '+93700333444', 'active'),
    ('واتساپ سوداگری',     '+93700555666', 'active')
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- ============================================================
-- 13. EMPLOYEES — کارمندان (۷ کارمند)
-- ============================================================

-- کارمند ۱ — مدیر فروش
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-001', 'احمد کریمی',   'محمد کریمی',
     '0700111222', '0700111222',
     'کابل، خیرخانه، سرک ۳',
     '2023-01-15', 'active',
     'مدیر ارشد فروش — ۵ سال تجربه در تجارت الکترونیک')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۲ — کارشناس فروش
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-002', 'فاطمه احمدی',  'عبدالله احمدی',
     '0700333444', '0700333444',
     'کابل، تایمنی، سرک ۲',
     '2023-03-10', 'active',
     'کارشناس ارشد فروش — متخصص پوشاک زنانه')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۳ — سرپرست فروش
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-003', 'محمد رحیمی',   'عبدالرحمن رحیمی',
     '0700555666', '0700555666',
     'کابل، دشت برچی، ناحیه ۱۳',
     '2023-06-20', 'active',
     'سرپرست تیم فروش — مسئول منطقه کابل')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۴ — کارمند فروش
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-004', 'سارا احمدی',   'نورمحمد احمدی',
     '0700777888', '0700777888',
     'کابل، ناحیه ۴، کارته نو',
     '2023-09-01', 'active',
     'کارمند فروش — متخصص لوازم آرایشی')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۵ — انباردار
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-005', 'عبدالحمید نظری', 'غلام نظری',
     '0700999000', '0700999000',
     'کابل، پغمان، قلعه نو',
     '2023-02-01', 'active',
     'مسئول گدام مرکزی — مدیریت موجودی')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۶ — حسابدار
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-006', 'زهرا صادقی',   'علی صادقی',
     '0700222333', '0700222333',
     'کابل، وزیر اکبر خان، سرک ۱۵',
     '2023-04-15', 'active',
     'حسابدار ارشد — مدیریت مالی و حقوق')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- کارمند ۷ — مدیر مارکتینگ
INSERT INTO employees
    (employee_code, full_name, father_name, phone, whatsapp,
     address, contract_start, status, description)
VALUES
    ('EMP-007', 'مهدی حسینی',   'سید حسینی',
     '0700444555', '0700444555',
     'کابل، شهرنو، سرک ۱۰',
     '2023-07-01', 'active',
     'مدیر مارکتینگ — مسئول کمپین‌های تبلیغاتی')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- ============================================================
-- 14. EMPLOYEE SALARY SETTINGS — تنظیمات حقوق
-- ============================================================
-- (افزودن تنظیمات پایه برای کارمندان فروش)
INSERT INTO employee_salary_settings
    (employee_id, base_monthly_salary, fixed_commission_per_order,
     profit_commission_percent, enable_fixed_commission,
     enable_profit_commission, commissionable_profit_basis,
     effective_start)
SELECT e.id, 15000.00, 100.00, 5.00, 1, 1, 'net_profit', '2023-01-01'
FROM employees e WHERE e.employee_code = 'EMP-001'
ON DUPLICATE KEY UPDATE base_monthly_salary = VALUES(base_monthly_salary);

INSERT INTO employee_salary_settings
    (employee_id, base_monthly_salary, fixed_commission_per_order,
     profit_commission_percent, enable_fixed_commission,
     enable_profit_commission, commissionable_profit_basis,
     effective_start)
SELECT e.id, 12000.00, 80.00, 4.00, 1, 1, 'net_profit', '2023-03-10'
FROM employees e WHERE e.employee_code = 'EMP-002'
ON DUPLICATE KEY UPDATE base_monthly_salary = VALUES(base_monthly_salary);

INSERT INTO employee_salary_settings
    (employee_id, base_monthly_salary, fixed_commission_per_order,
     profit_commission_percent, enable_fixed_commission,
     enable_profit_commission, commissionable_profit_basis,
     effective_start)
SELECT e.id, 18000.00, 120.00, 6.00, 1, 1, 'net_profit', '2023-06-20'
FROM employees e WHERE e.employee_code = 'EMP-003'
ON DUPLICATE KEY UPDATE base_monthly_salary = VALUES(base_monthly_salary);

-- ============================================================
-- 15. CUSTOMERS — مشتریان (۱۲ مشتری)
-- ============================================================
INSERT INTO customers
    (full_name, phone, whatsapp, province_id, district_id,
     address, description)
VALUES
    ('محمد رحیمی',        '0770111222', '0770111222',
     'KAB', 'KAB-CEN', 'کابل، ناحیه ۴، سرک ۱۵، خانه ۲۳',
     'مشتری دائمی — خریدهای ماهانه'),

    ('سارا احمدی',        '0770333444', '0770333444',
     'KAB', 'KAB-TAI', 'کابل، تایمنی، سرک ۲، کوچه ۵',
     'علاقه‌مند به پوشاک زنانه'),

    ('عبدالله کریمی',     '0770555666', '0770555666',
     'HER', 'HER-CEN', 'هرات، ناحیه ۳، چوک گلها',
     'مشتری عمده‌فروش'),

    ('فاطمه نوری',        '0770777888', '0770777888',
     'BAL', 'BAL-MAZ', 'مزار شریف، ناحیه ۲، سرک عرب‌ها',
     'خرید لوازم خانه'),

    ('محمد یوسف',         '0770999000', '0770999000',
     'KAN', 'KAN-CEN', 'قندهار، ناحیه ۱، سرک میدان',
     'مشتری ورزشی — خرید لوازم ورزشی'),

    ('زهرا صادقی',        '0770000111', '0770000111',
     'NAN', 'NAN-JAL', 'جلال‌آباد، ناحیه ۲، سرک پوهنتون',
     'خرید لوازم آرایشی'),

    ('عبدالحمید نظری',   '0772222333', '0772222333',
     'KAB', 'KAB-DAS', 'کابل، دشت برچی، ناحیه ۱۳، سرک ۵',
     'خرید عطر و ادکلن'),

    ('مریم حسینی',        '0774444555', '0774444555',
     'HER', 'HER-INJ', 'هرات، انجیل، سرک اصلی',
     'خرید پوشاک زنانه'),

    ('علی اکبری',        '0776666777', '0776666777',
     'BAM', 'BAM-CEN', 'بامیان، مرکز، سرک بودا',
     'مشتری گردشگر — خرید سوغات'),

    ('نرگس احمدی',       '0778888999', '0778888999',
     'KAB', 'KAB-KHA', 'کابل، خیرخانه، سرک ۳',
     'خرید لوازم الکترونیکی'),

    ('رضا محمدی',        '0771111000', '0771111000',
     'GHA', 'GHA-CEN', 'غزنی، مرکز، سرک عمومی',
     'مشتری عمده'),

    ('سمیرا رحیمی',      '0773333555', '0773333555',
     'KAB', 'KAB-PAG', 'کابل، پغمان، قلعه نو',
     'خرید پوشاک مردانه')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- ============================================================
-- 16. PRODUCTS — محصولات (۱۵ محصول)
-- ============================================================
INSERT INTO products
    (sku, name, category_id, product_type, real_price, sale_price,
     size_weight, stock_alert_amount, description, use_for, status)
VALUES
    ('SKU-001', 'پیراهن مردانه آستین بلند',
     (SELECT id FROM product_categories WHERE name='پوشاک مردانه' LIMIT 1),
     'پیراهن', 450.00, 850.00, 'سایز M-XXL', 10,
     'پیراهن نخی با کیفیت بالا، مناسب فصل بهار و تابستان',
     'پوشاک روزمره', 'active'),

    ('SKU-002', 'شلوار جین مردانه',
     (SELECT id FROM product_categories WHERE name='پوشاک مردانه' LIMIT 1),
     'شلوار', 600.00, 1200.00, 'سایز 30-40', 8,
     'شلوار جین کلاسیک با دوخت مقاوم',
     'پوشاک روزمره', 'active'),

    ('SKU-003', 'مانتو زنانه ایرانی',
     (SELECT id FROM product_categories WHERE name='پوشاک زنانه' LIMIT 1),
     'مانتو', 800.00, 1600.00, 'سایز S-XL', 6,
     'مانتو مجلسی با پارچه با کیفیت، مناسب مهمانی',
     'پوشاک مجلسی', 'active'),

    ('SKU-004', 'شال زنانه ابریشمی',
     (SELECT id FROM product_categories WHERE name='پوشاک زنانه' LIMIT 1),
     'شال', 250.00, 500.00, 'ابعاد 180×70 سانتی‌متر', 15,
     'شال ابریشمی طرح سنتی افغانی',
     'پوشاک سنتی', 'active'),

    ('SKU-005', 'کتانی ورزشی مردانه',
     (SELECT id FROM product_categories WHERE name='کفش و کتانی' LIMIT 1),
     'کتانی', 900.00, 1800.00, 'سایز 40-45', 12,
     'کتانی سبک مناسب ورزش و پیاده‌روی',
     'کفش ورزشی', 'active'),

    ('SKU-006', 'کفش چرم زنانه',
     (SELECT id FROM product_categories WHERE name='کفش و کتانی' LIMIT 1),
     'کفش', 700.00, 1400.00, 'سایز 36-41', 10,
     'کفش چرم طبیعی با کفی طبی',
     'کفش روزمره', 'active'),

    ('SKU-007', 'گوشی هوشمند سامسونگ A54',
     (SELECT id FROM product_categories WHERE name='لوازم الکترونیکی' LIMIT 1),
     'گوشی موبایل', 12000.00, 15500.00, '128 گیگابایت', 3,
     'گوشی هوشمند با دوربین ۵۰ مگاپیکسل',
     'ارتباطات', 'active'),

    ('SKU-008', 'هدفون بلوتوثی',
     (SELECT id FROM product_categories WHERE name='لوازم الکترونیکی' LIMIT 1),
     'هدفون', 800.00, 1500.00, 'بی‌سیم', 8,
     'هدفون بی‌سیم با کیفیت صدای بالا',
     'سرگرمی', 'active'),

    ('SKU-009', 'پاور بانک ۲۰۰۰۰ میلی‌آمپر',
     (SELECT id FROM product_categories WHERE name='لوازم الکترونیکی' LIMIT 1),
     'پاور بانک', 600.00, 1100.00, '۲۰۰۰۰ mAh', 10,
     'شارژر همراه با ظرفیت بالا',
     'لوازم جانبی', 'active'),

    ('SKU-010', 'فرش دستباف افغانی',
     (SELECT id FROM product_categories WHERE name='لوازم خانه' LIMIT 1),
     'فرش', 8000.00, 15000.00, '۳×۲ متر', 2,
     'فرش دستباف با طرح سنتی افغانی، رنگ طبیعی',
     'دکوراسیون خانه', 'active'),

    ('SKU-011', 'ست قابلمه گرانیتی',
     (SELECT id FROM product_categories WHERE name='لوازم خانه' LIMIT 1),
     'ظروف آشپزخانه', 1500.00, 2800.00, '۸ پارچه', 5,
     'ست قابلمه نچسب گرانیتی با کیفیت بالا',
     'آشپزخانه', 'active'),

    ('SKU-012', 'ست لوازم آرایشی',
     (SELECT id FROM product_categories WHERE name='لوازم آرایشی' LIMIT 1),
     'آرایشی', 1200.00, 2200.00, '۱۰ تکه', 8,
     'ست کامل آرایشی شامل رژ، ریمل، کرم پودر',
     'آرایش روزانه', 'active'),

    ('SKU-013', 'عطر مردانه فرانسوی',
     (SELECT id FROM product_categories WHERE name='عطر و ادکلن' LIMIT 1),
     'عطر', 1800.00, 3200.00, '۱۰۰ میلی‌لیتر', 6,
     'عطر مردانه با رایحه چوبی و پایدار',
     'عطر روزمره', 'active'),

    ('SKU-014', 'توپ فوتبال حرفه‌ای',
     (SELECT id FROM product_categories WHERE name='لوازم ورزشی' LIMIT 1),
     'توپ ورزشی', 400.00, 800.00, 'سایز ۵', 15,
     'توپ فوتبال سایز رسمی با جنس PVC',
     'ورزش', 'active'),

    ('SKU-015', 'دمبل ۱۰ کیلوگرمی',
     (SELECT id FROM product_categories WHERE name='لوازم ورزشی' LIMIT 1),
     'دمبل', 800.00, 1400.00, '۱۰ کیلوگرم', 10,
     'دمبل با روکش لاستیکی، مناسب تمرین خانگی',
     'بدنسازی', 'active')
ON DUPLICATE KEY UPDATE sale_price = VALUES(sale_price);

-- ============================================================
-- 17. INVENTORY BALANCES — موجودی گدام
-- ============================================================
-- هر محصول به مقدار مشخصی موجودی اولیه دارد
INSERT INTO inventory_balances (warehouse_id, product_id, quantity)
SELECT w.id, p.id,
    CASE p.sku
        WHEN 'SKU-001' THEN 50
        WHEN 'SKU-002' THEN 40
        WHEN 'SKU-003' THEN 30
        WHEN 'SKU-004' THEN 60
        WHEN 'SKU-005' THEN 35
        WHEN 'SKU-006' THEN 25
        WHEN 'SKU-007' THEN 10
        WHEN 'SKU-008' THEN 45
        WHEN 'SKU-009' THEN 30
        WHEN 'SKU-010' THEN 5
        WHEN 'SKU-011' THEN 20
        WHEN 'SKU-012' THEN 25
        WHEN 'SKU-013' THEN 18
        WHEN 'SKU-014' THEN 55
        WHEN 'SKU-015' THEN 20
        ELSE 0
    END
FROM products p
CROSS JOIN warehouses w
WHERE w.name = 'گدام مرکزی'
  AND NOT EXISTS (
    SELECT 1 FROM inventory_balances ib
    WHERE ib.product_id = p.id AND ib.warehouse_id = w.id
  );

-- ============================================================
-- 18. SYSTEM SETTINGS — تنظیمات سیستم
-- ============================================================
INSERT INTO settings (setting_key, setting_value, description) VALUES
    ('company_name',            'موراد فروشگاه آنلاین',          'نام فروشگاه'),
    ('primary_currency',        'AFN',                            'واحد پول اصلی'),
    ('usd_exchange_rate',       '70',                             'نرخ تبدیل دالر'),
    ('low_stock_default_alert', '5',                              'هشدار موجودی کم'),
    ('default_language',        'fa',                             'زبان پیش‌فرض'),
    ('company_phone',           '+93 700 111 222',                'شماره تماس'),
    ('company_email',           'info@morad.af',                  'ایمیل شرکت'),
    ('company_address',         'کابل، افغانستان',                'آدرس شرکت')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ============================================================
-- 19. SUPER ADMIN USER — کاربر مدیر ارشد
-- ============================================================
INSERT INTO users (role_id, username, email, password_hash, status)
SELECT
    (SELECT id FROM roles WHERE name = 'super_admin' LIMIT 1),
    'superadmin',
    'superadmin@morad.af',
    '$2y$12$QzCQQX.H9dU8HXW9d8wnWuITAlw/lFD1zFKHjFki.xu.CO9a29r6W',
    'active'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'superadmin');

-- ============================================================
-- 20. ADMIN USER — کاربر مدیر
-- ============================================================
INSERT INTO users (role_id, username, email, password_hash, status)
SELECT
    (SELECT id FROM roles WHERE name = 'admin' LIMIT 1),
    'admin',
    'admin@morad.af',
    '$2y$12$QzCQQX.H9dU8HXW9d8wnWuITAlw/lFD1zFKHjFki.xu.CO9a29r6W',
    'active'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- ============================================================
-- 21. MANAGER USER — کاربر سرپرست
-- ============================================================
INSERT INTO users (role_id, username, email, password_hash, status)
SELECT
    (SELECT id FROM roles WHERE name = 'manager' LIMIT 1),
    'manager',
    'manager@morad.af',
    '$2y$12$QzCQQX.H9dU8HXW9d8wnWuITAlw/lFD1zFKHjFki.xu.CO9a29r6W',
    'active'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'manager');

-- ============================================================
-- 22. EMPLOYEE USERS — کاربران کارمندان
-- ============================================================
INSERT INTO users (role_id, username, email, password_hash, status, employee_id)
SELECT
    (SELECT id FROM roles WHERE name = 'employee' LIMIT 1),
    'ahmad.karimi',
    'ahmad@morad.af',
    '$2y$12$QzCQQX.H9dU8HXW9d8wnWuITAlw/lFD1zFKHjFki.xu.CO9a29r6W',
    'active',
    (SELECT id FROM employees WHERE employee_code = 'EMP-001' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'ahmad.karimi');

INSERT INTO users (role_id, username, email, password_hash, status, employee_id)
SELECT
    (SELECT id FROM roles WHERE name = 'employee' LIMIT 1),
    'fatima.ahmadi',
    'fatima@morad.af',
    '$2y$12$QzCQQX.H9dU8HXW9d8wnWuITAlw/lFD1zFKHjFki.xu.CO9a29r6W',
    'active',
    (SELECT id FROM employees WHERE employee_code = 'EMP-002' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'fatima.ahmadi');

-- ============================================================
-- SET FOREIGN KEY CHECKS BACK
-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- ✅ SEED COMPLETE
-- ============================================================
SELECT '✓ Persian seed data inserted successfully' AS status;