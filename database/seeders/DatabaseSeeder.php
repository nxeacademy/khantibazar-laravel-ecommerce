<?php
namespace Database\Seeders;
use App\Models\{Category, Coupon, Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(['email'=>'admin@khantibazar.com'], ['name'=>'Khantibazar Admin','phone'=>'01700000001','password'=>Hash::make('Admin@12345'),'is_admin'=>true]);
        User::updateOrCreate(['email'=>'customer@demo.khantibazar'], ['name'=>'Demo Customer','phone'=>'01700000002','password'=>Hash::make('Customer@123'),'address'=>'House 12, Road 5, Dhanmondi','district'=>'Dhaka','is_admin'=>false]);
        $cats = [
            ['মধু','Natural Honey','honey'], ['তেল ও ঘি','Oils & Ghee','oils-ghee'], ['মসলা','Spices & Masala','spices'],
            ['খেজুর ও শুকনো ফল','Dates & Dry Fruits','dates-dry-fruits'], ['চাল, আটা ও ডাল','Rice, Flour & Lentils','rice-grains'],
            ['চা ও পানীয়','Tea & Drinks','tea-drinks'], ['অর্গানিক গ্রোসারি','Organic Grocery','organic'], ['স্ন্যাকস','Healthy Snacks','snacks'],
        ];
        $catIds = [];
        foreach ($cats as $i => [$bn,$en,$slug]) { $c = Category::updateOrCreate(['slug'=>$slug], ['name'=>$en,'name_bn'=>$bn,'sort_order'=>$i]); $catIds[$slug] = $c->id; }
        // [name, bn, category, price, compare, badge, featured, sold, variants]
        $products = [
            ['Pure Blossom Honey','খাঁটি ফুলের মধু','honey',700,850,'Best Selling',1,3200,[['500g',700],['1kg',1350]]],
            ['Black Seed Honey','কালোজিরা মধু','honey',750,900,'',0,1450,[['250g',420],['500g',750]]],
            ['Cold-Pressed Mustard Oil','খাঁটি সরিষার তেল','oils-ghee',360,420,'Best Selling',1,5100,[['1 Liter',360],['2 Liter',700],['5 Liter',1650]]],
            ['Pure Gawa Ghee','খাঁটি গাওয়া ঘি','oils-ghee',950,1100,'',1,2800,[['500g',950],['1kg',1850]]],
            ['Extra Virgin Coconut Oil','ভার্জিন নারকেল তেল','oils-ghee',850,null,'New Arrival',0,640,[['500ml',850]]],
            ['Turmeric Powder','হলুদ গুঁড়া','spices',295,350,'Offer',0,3900,[['250g',165],['500g',295]]],
            ['Red Chili Powder','মরিচ গুঁড়া','spices',400,480,'',0,2100,[['250g',220],['500g',400]]],
            ['Biryani Masala Mix','বিরিয়ানি মসলা','spices',60,80,'Offer',1,8600,[['40g',60]]],
            ['Premium Medjool Dates','মেডজুল খেজুর','dates-dry-fruits',2200,2600,'Best Selling',1,1750,[['500g',1150],['1kg',2200]]],
            ['Ajwa Dates','আজওয়া খেজুর','dates-dry-fruits',1250,1450,'',0,980,[['500g',1250]]],
            ['Roasted Cashew Nuts','কাজু বাদাম','dates-dry-fruits',1000,1200,'New Arrival',0,720,[['500g',1000]]],
            ['Premium Miniket Rice','মিনিকেট চাল','rice-grains',1450,null,'',1,2600,[['5kg',750],['10kg',1450]]],
            ['Red Lentil (Moshur Dal)','মসুর ডাল','rice-grains',320,380,'Offer',0,3100,[['1kg',320],['2kg',620]]],
            ['Himalayan Pink Salt','পিংক সল্ট','organic',675,780,'',0,890,[['500g',675]]],
            ['Organic Apple Cider Vinegar','আপেল সিডার ভিনেগার','organic',795,950,'New Arrival',1,540,[['500ml',795]]],
            ['Sylhet Gold Tea','সিলেট গোল্ড চা','tea-drinks',300,360,'Best Selling',0,4300,[['250g',300],['500g',580]]],
            ['Lachcha Semai','লাচ্ছা সেমাই','snacks',750,850,'Offer',0,1600,[['500g',750]]],
            ['Mixed Nuts & Honey Bar','মিক্সড নাট বার','snacks',450,null,'New Arrival',0,380,[['6 pcs',450]]],
        ];
        $stockMap = ['Ajwa Dates'=>8,'Organic Apple Cider Vinegar'=>6,'Premium Medjool Dates'=>14,'Mixed Nuts & Honey Bar'=>0,'Lachcha Semai'=>11];
        Coupon::updateOrCreate(['code'=>'WELCOME10'], ['type'=>'percent','value'=>10,'min_subtotal'=>500,'max_discount'=>500,'is_active'=>true]);
        Coupon::updateOrCreate(['code'=>'KHANTI150'], ['type'=>'flat','value'=>150,'min_subtotal'=>1500,'is_active'=>true]);
        foreach ($products as [$name,$bn,$cat,$price,$compare,$badge,$feat,$sold,$variants]) {
            $p = Product::updateOrCreate(['slug'=>Str::slug($name)], [
                'category_id'=>$catIds[$cat],'name'=>$name,'name_bn'=>$bn,'price'=>$price,'compare_price'=>$compare,
                'badge'=>$badge ?: null,'is_featured'=>(bool)$feat,'sold_count'=>$sold,'stock'=>$stockMap[$name] ?? 120,'rating'=>4.8,
                'image'=>'/images/products/'.Str::slug($name).'.svg',
                'description'=>'Farm-sourced, quality-checked and hygienically packed by Khantibazar. ১০০% খাঁটি ও ভেজালমুক্ত — every batch is checked before dispatch, with easy replacement if anything arrives damaged.',
            ]);
            $p->variants()->delete();
            foreach ($variants as [$label,$vprice]) $p->variants()->create(['label'=>$label,'price'=>$vprice,'stock'=>100]);
        }
    }
}
