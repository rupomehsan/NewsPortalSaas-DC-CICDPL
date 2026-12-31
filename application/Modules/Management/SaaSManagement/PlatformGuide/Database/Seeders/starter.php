<?php

/** The guides a new installation starts with: [section, packages, title, text] */
$all = ['basic', 'medium', 'pro'];

return [
    ['start', $all, ['bn' => 'দোকান চালু করার প্রথম ৫টি কাজ', 'en' => 'The first 5 things to do'], [
        'bn' => "১. Site Settings খুলে দোকানের নাম, লোগো, ফোন নম্বর আর ঠিকানা দিন।\n২. প্রথম পণ্যটি যোগ করুন: নাম, দাম আর পরিষ্কার ছবি।\n৩. Delivery areas-এ কোথায় কত ডেলিভারি চার্জ, ঠিক করুন।\n৪. Site Settings-এর Social Links-এ WhatsApp নম্বর আর Facebook পেজের লিংক দিন।\n৫. নিজে একটি পরীক্ষামূলক অর্ডার দিয়ে দেখুন, সেটি Orders-এ এসেছে কি না।",
        'en' => "1. Open Site Settings and fill in the shop name, logo, phone number and address.\n2. Add the first product: name, price and a clear picture.\n3. In Delivery areas, set the delivery charge for each area.\n4. In Site Settings, Social Links, add your WhatsApp number and Facebook page.\n5. Place a test order yourself and see that it arrives in Orders.",
    ]],
    ['product', ['basic'], ['bn' => 'পণ্য যোগ করা', 'en' => 'Adding a product'], [
        'bn' => "মেনু: Shop → Products\n\n১. নতুন পণ্যের বোতাম চাপুন।\n২. নাম, দাম আর বিবরণ লিখুন।\n৩. ছবি দিন। jpg, png বা webp, সর্বোচ্চ ১০ MB।\n৪. সেভ করে ওয়েবসাইট খুলে দেখুন।\n\nএকাধিক পণ্য রাখলে ক্রেতা অর্ডার ফর্ম থেকেই পণ্য বেছে নিতে পারবেন।",
        'en' => "Menu: Shop → Products\n\n1. Press the button for a new product.\n2. Write the name, price and description.\n3. Add pictures: jpg, png or webp, at most 10 MB.\n4. Save, then open your website to see it.\n\nWith several products, the customer picks one in the order form.",
    ]],
    ['product', ['medium'], ['bn' => 'পণ্য, ক্যাটাগরি ও সাইজ-রং', 'en' => 'Products, categories, sizes and colours'], [
        'bn' => "মেনু: Shop → Products\n\n১. আগে Categories-এ ক্যাটাগরি বানান, যেমন পাঞ্জাবি, শার্ট।\n২. Attributes-এ সাইজ ও রং বানান।\n৩. Products-এ গিয়ে নতুন পণ্য দিন: নাম, ক্যাটাগরি, দাম, ছবি, আর যে সাইজ-রং আছে।\n৪. পুরোনো দাম দিলে ওয়েবসাইটে ছাড় দেখাবে।",
        'en' => "Menu: Shop → Products\n\n1. First make your categories, such as panjabi or shirt.\n2. Make the sizes and colours in Attributes.\n3. Add the product: name, category, price, pictures, and the sizes and colours you have.\n4. With an old price filled in, the website shows the discount.",
    ]],
    ['product', ['pro'], ['bn' => 'পণ্য ও সাইজ-রঙের দাম', 'en' => 'Products and the price of each size and colour'], [
        'bn' => "মেনু: E-commerce → Product management\n\n১. Categories আর Attributes (সাইজ, রং) একবার বানিয়ে নিন।\n২. Products-এ নতুন পণ্য দিন।\n৩. প্রতিটি সাইজ-রঙের আলাদা দাম, SKU, barcode ও ছবি দেওয়া যায়।\n৪. মাল কিনলে Purchases থেকে স্টকে তুলুন।\n\nস্টকের ঘর খালি রাখলে সেটি গোনা হয় না, সবসময় কেনা যায়। 0 দিলে \"স্টক শেষ\" দেখায়।",
        'en' => "Menu: E-commerce → Product management\n\n1. Make your categories and attributes (size, colour) once.\n2. Add the product in Products.\n3. Every size and colour can have its own price, SKU, barcode and picture.\n4. Bring bought goods into stock with Purchases.\n\nAn empty stock field is not counted: it can always be bought. 0 means sold out.",
    ]],
    ['order', ['basic', 'medium'], ['bn' => 'অর্ডার এলে কী করবেন', 'en' => 'What to do when an order arrives'], [
        'bn' => "মেনু: Shop → Orders\n\n১. নতুন অর্ডার Pending অবস্থায় আসে।\n২. ক্রেতাকে ফোন করে নিশ্চিত হলে Confirmed করুন।\n৩. পাঠানোর পর Shipped, পৌঁছে গেলে Delivered করুন।\n৪. না নিলে Cancelled বা Returned করুন।\n\nSteadfast ব্যবহার করলে Site Settings → Courier-এ key বসান, তারপর অর্ডারের ভেতর থেকেই কুরিয়ারে পাঠানো যায়।",
        'en' => "Menu: Shop → Orders\n\n1. A new order arrives as Pending.\n2. Call the customer; once they agree, make it Confirmed.\n3. Shipped when it leaves, Delivered when it has arrived.\n4. Not taken: Cancelled or Returned.\n\nWith Steadfast: put your keys in Site Settings → Courier, then send the parcel from inside the order.",
    ]],
    ['order', ['pro'], ['bn' => 'অর্ডার, কুরিয়ার ও ফেরত', 'en' => 'Orders, courier and returns'], [
        'bn' => "মেনু: E-commerce → Order management\n\n১. অর্ডার এলেই স্টক কমে যায়।\n২. ফোনে নিশ্চিত হয়ে Confirmed করুন, পাঠালে Shipped, পৌঁছালে Delivered।\n৩. Delivered হলে বিক্রি ও লাভ হিসাবে নিজে বসে।\n৪. Cancelled বা Returned করলে মাল স্টকে ফেরে।\n৫. কয়েক পিস ফেরত এলে Returns & refunds থেকে নিন।\n\nSteadfast-এর key দিন Site Settings → Courier-এ।",
        'en' => "Menu: E-commerce → Order management\n\n1. Stock goes down as soon as an order arrives.\n2. Confirm it by phone (Confirmed), then Shipped, then Delivered.\n3. When Delivered, the sale and the profit go into the accounts by themselves.\n4. Cancelled or Returned puts the goods back in stock.\n5. For a few pieces that come back, use Returns & refunds.\n\nPut your Steadfast keys in Site Settings → Courier.",
    ]],
    ['order', ['pro'], ['bn' => 'POS: দোকানে বসে বিক্রি', 'en' => 'POS: selling at the counter'], [
        'bn' => "উপরের মাঝখানে POS বোতাম চাপুন।\n\n১. ক্যাশ খুলুন: ড্রয়ারে কত টাকা আছে লিখুন।\n২. barcode স্ক্যান করুন, নাম লিখুন বা ছবিতে চাপ দিন।\n৩. টাকা নিন (F9)। ক্যাশ, bKash, কার্ড, ভাগ করেও নেওয়া যায়।\n৪. রিসিট প্রিন্ট করুন।\n৫. দিন শেষে ক্যাশ বন্ধ করুন, কম-বেশি হলে জানাবে।",
        'en' => "Press the POS button in the middle of the header.\n\n1. Open the cash: write how much is in the drawer.\n2. Scan the barcode, type the name or press the picture.\n3. Take the money (F9): cash, bKash, card, or split over several.\n4. Print the receipt.\n5. Close the cash at the end of the day; it tells you what is short or over.",
    ]],
    ['website', ['basic', 'medium'], ['bn' => 'ওয়েবসাইট সাজানো', 'en' => 'Setting up the website'], [
        'bn' => "১. Website content থেকে লেখা ও ছবি বদলান।\n২. My shop → Website Template থেকে পছন্দের ডিজাইন বাছুন।\n৩. Site Settings থেকে লোগো ও ঠিকানা দিন।\n৪. বদলানোর পর ওয়েবসাইট খুলে ফোনেও একবার দেখে নিন।",
        'en' => "1. Change the texts and pictures in Website content.\n2. Pick a design in My shop → Website Template.\n3. Add the logo and address in Site Settings.\n4. After a change, open your website and look at it on a phone too.",
    ]],
    ['website', ['pro'], ['bn' => 'ওয়েবসাইট সাজানো: ব্যানার, পেজ ও যোগাযোগ', 'en' => 'Setting up the website: banners, pages and contact'], [
        'bn' => "মেনু: E-commerce → Website\n\n১. Hero section আর Banners থেকে হোম পেজের ছবি দিন।\n২. FAQ, About Page আর Terms And Policy পূরণ করুন। যা খালি থাকবে তা ওয়েবসাইটে দেখাবে না।\n৩. Outlet-এ শোরুমের ঠিকানা দিন।\n৪. Site Settings → Social Links-এ যা যা দেবেন, যোগাযোগ পেজে সব দেখাবে।\n৫. ওয়েবসাইটের রং ও ভাষা Site Settings থেকে বদলানো যায়।",
        'en' => "Menu: E-commerce → Website\n\n1. Add the home page pictures in Hero section and Banners.\n2. Fill in FAQ, About Page and Terms And Policy. What is empty is not shown.\n3. Add your showrooms in Outlet.\n4. Everything under Site Settings → Social Links appears on the contact page.\n5. The colour and language of the website are in Site Settings.",
    ]],
    ['website', $all, ['bn' => 'ডেলিভারি চার্জ ঠিক করা', 'en' => 'Setting the delivery charge'], [
        'bn' => "Delivery areas মেনু খুলুন (Pro-তে E-commerce → Configuration-এর ভেতরে)।\n\nপ্রতিটি এলাকার নাম আর চার্জ দিন, যেমন ঢাকার ভেতরে ৬০, ঢাকার বাইরে ১২০। ক্রেতা অর্ডারের সময় এলাকা বাছলে চার্জ নিজে যোগ হয়।",
        'en' => "Open Delivery areas (in Pro it is inside E-commerce → Configuration).\n\nGive each area a name and a charge, for example inside Dhaka 60, outside Dhaka 120. The customer picks the area and the charge is added.",
    ]],
    ['stock', ['pro'], ['bn' => 'মাল কেনা ও স্টক', 'en' => 'Purchases and stock'], [
        'bn' => "মেনু: Inventory & stock\n\n১. Suppliers-এ যার কাছ থেকে কেনেন তাঁর নাম দিন।\n২. মাল এলে Purchases-এ লিখুন: কোন পণ্য, কত পিস, কেনা দাম। স্টক নিজে বাড়ে।\n৩. Stock পেজে কী শেষ হয়ে আসছে দেখুন।\n৪. গুনে কম-বেশি পেলে Stock পেজ থেকেই ঠিক করুন।\n৫. Sales and profit-এ কোন পণ্যে কত লাভ দেখুন।\n\nকেনা দাম ক্রেতা কখনো দেখেন না।",
        'en' => "Menu: Inventory & stock\n\n1. Add the people you buy from in Suppliers.\n2. When goods arrive, write them in Purchases: product, pieces and buying price. The stock goes up by itself.\n3. See what is running out on the Stock page.\n4. If a count differs, correct it on the Stock page.\n5. Sales and profit shows what each product earns.\n\nCustomers never see the buying price.",
    ]],
    ['accounts', ['pro'], ['bn' => 'হিসাব: প্রতিদিন কী করবেন', 'en' => 'Accounts: what to do every day'], [
        'bn' => "মেনু: Accounts\n\n১. বিক্রি, ফেরত আর মাল কেনা নিজে থেকেই হিসাবে বসে।\n২. আপনি শুধু খরচ লিখুন: Transactions → Expenses (ভাড়া, বেতন, বিজ্ঞাপন)।\n৩. কুরিয়ার টাকা দিলে Receivable & payable → Courier payments-এ তুলুন।\n৪. মাস শেষে Financial reports → Profit & loss দেখুন।\n\nশুরুতে একবার Accounts setup → Opening balance-এ হাতে ও ব্যাংকে কত টাকা আছে লিখুন।",
        'en' => "Menu: Accounts\n\n1. Sales, returns and purchases are written by themselves.\n2. You only write the expenses: Transactions → Expenses (rent, salary, ads).\n3. When the courier pays, enter it in Receivable & payable → Courier payments.\n4. At the end of the month, look at Financial reports → Profit & loss.\n\nOnce at the start: write the cash and bank money you have in Accounts setup → Opening balance.",
    ]],
    ['customer', ['pro'], ['bn' => 'ক্রেতা, ফলো-আপ ও মেসেজ', 'en' => 'Customers, follow-ups and messages'], [
        'bn' => "মেনু: CRM\n\n১. অর্ডার হলেই ক্রেতা Customers-এ নিজে যোগ হন।\n২. Follow-ups-এ দেখুন আজ কাকে ফোন করতে হবে।\n৩. ওয়েবসাইটের যোগাযোগ পেজের প্রশ্ন ও অভিযোগ আসে Messages-এ।\n৪. Marketing → Unfinished orders-এ যাঁরা অর্ডার শেষ করেননি তাঁদের নম্বর পাবেন।",
        'en' => "Menu: CRM\n\n1. Everyone who orders is added to Customers by itself.\n2. Follow-ups shows who to call today.\n3. Questions and complaints from the contact page arrive in Messages.\n4. Marketing → Unfinished orders has the numbers of people who did not finish their order.",
    ]],
    ['settings', $all, ['bn' => 'কর্মীর জন্য আলাদা লগইন', 'en' => 'A login for your staff'], [
        'bn' => "১. Roles & Permissions-এ একটি role বানান, যেমন \"অর্ডার দেখবে\"। যে মেনুগুলো দেখাতে চান শুধু সেগুলো টিক দিন।\n২. Users-এ কর্মীর নাম ও ইমেইল দিয়ে ওই role বাছুন।\n\nনিজের পাসওয়ার্ড কাউকে দেবেন না।",
        'en' => "1. In Roles & Permissions make a role, for example \"Orders only\". Tick only the menus they may see.\n2. In Users add the person's name and e-mail and pick that role.\n\nNever share your own password.",
    ]],
    ['billing', $all, ['bn' => 'বিল দেওয়া ও প্যাকেজ বদলানো', 'en' => 'Paying the bill and changing the package'], [
        'bn' => "মেনু: My shop → Billing & plan\n\n১. প্ল্যান বেছে ইনভয়েস তৈরি করুন।\n২. দেখানো নম্বরে টাকা পাঠিয়ে Transaction ID জমা দিন।\n৩. আমরা মিলিয়ে দেখে চালু করে দেব।\n\nবড় প্যাকেজে গেলে আগের সব তথ্য থেকে যায়।",
        'en' => "Menu: My shop → Billing & plan\n\n1. Choose a plan and make the invoice.\n2. Send the money to the number shown and submit the Transaction ID.\n3. We check it and open the plan.\n\nMoving to a bigger package keeps all your data.",
    ]],
];
