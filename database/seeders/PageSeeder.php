<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\Section;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing to avoid duplicates
        Section::where('sectionable_type', Page::class)->delete();
        Page::truncate();

        // 1. About Us Page
        $about = Page::create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'meta_description' => 'Learn more about E-Shop, your premium multi-vendor marketplace.',
            'status' => 1,
        ]);

        Section::create([
            'sectionable_id' => $about->id,
            'sectionable_type' => Page::class,
            'type' => 'image_text',
            'content' => [
                'title' => 'Our Mission',
                'body' => '<p>At E-Shop, we believe in connecting quality sellers with discerning buyers in a seamless, secure environment. Founded in 2024, our platform has grown from a small startup to a leading multi-vendor marketplace.</p><p>We prioritize transparency, innovation, and customer satisfaction above all else. Our team works tirelessly to ensure that every transaction is smooth and every interaction is positive.</p>',
                'image_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800', // Placeholder
                'side' => 'left'
            ],
            'sort_order' => 1
        ]);

        Section::create([
            'sectionable_id' => $about->id,
            'sectionable_type' => Page::class,
            'type' => 'cta_banner',
            'content' => [
                'title' => 'Become a Seller Today',
                'btn_text' => 'Join Now',
                'btn_link' => '/register'
            ],
            'sort_order' => 2
        ]);

        // 2. Privacy Policy
        $privacy = Page::create([
            'title' => 'Privacy Policy',
            'slug' => 'privacy-policy',
            'meta_description' => 'Our commitment to protecting your personal information.',
            'status' => 1,
        ]);

        Section::create([
            'sectionable_id' => $privacy->id,
            'sectionable_type' => Page::class,
            'type' => 'rich_text',
            'content' => [
                'body' => '<h2>1. Introduction</h2><p>Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal data when you use our website.</p><h2>2. Data Collection</h2><p>We collect information you provide directly to us when you create an account, make a purchase, or contact support. This may include your name, email address, and shipping information.</p><h2>3. How We Use Data</h2><p>We use your data to process orders, provide customer support, and improve our services.</p>'
            ],
            'sort_order' => 1
        ]);

        // 3. Return & Refund Policy
        $refund = Page::create([
            'title' => 'Return & Refund Policy',
            'slug' => 'return-refund-policy',
            'meta_description' => 'Hassle-free returns and refunds for all our customers.',
            'status' => 1,
        ]);

        Section::create([
            'sectionable_id' => $refund->id,
            'sectionable_type' => Page::class,
            'type' => 'rich_text',
            'content' => [
                'body' => '<h2>Easy Returns</h2><p>You have 30 calendar days to return an item from the date you received it. To be eligible for a return, your item must be unused and in the same condition that you received it.</p><h2>Refund Process</h2><p>Once we receive your item, we will inspect it and notify you that we have received your returned item. We will immediately notify you on the status of your refund after inspecting the item.</p>'
            ],
            'sort_order' => 1
        ]);

        // 4. FAQ
        $faq = Page::create([
            'title' => 'Frequently Asked Questions',
            'slug' => 'faq',
            'meta_description' => 'Quick answers to common questions about shipping, payments, and account management.',
            'status' => 1,
        ]);

        Section::create([
            'sectionable_id' => $faq->id,
            'sectionable_type' => Page::class,
            'type' => 'faq_accordion',
            'content' => [
                'faqs' => [
                    ['q' => 'How long does shipping take?', 'a' => 'Shipping typically takes 3-7 business days depending on your location and the vendor\'s processing time.'],
                    ['q' => 'Can I track my order?', 'a' => 'Yes, once your order is shipped, you will receive a tracking number via email and in your account dashboard.'],
                    ['q' => 'What payment methods do you accept?', 'a' => 'We accept all major credit cards, PayPal, and various digital wallets.'],
                    ['q' => 'How do I contact a seller?', 'a' => 'You can contact sellers through the messaging system in your account dashboard or via the support button on the product page.']
                ]
            ],
            'sort_order' => 1
        ]);

    }
}
