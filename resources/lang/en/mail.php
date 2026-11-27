<?php

return [
    'order_email_title' => 'Thank you for your order!',
    'order_email_hello' => 'Hello, :name!',
    'order_email_intro' => 'Your order has been received. Please wait for our operator to call you for confirmation.',
    'order_email_id' => 'Your order #',

    'order_email_note_confirm' => 'The order is considered confirmed after a call from our operator.',
    'order_email_note_call' => 'If the operator does not contact you within 10–15 minutes, please call us at the phone number below.',

    'order_email_block_order' => 'Order details',
    'order_email_item' => 'Item',
    'order_email_quantity' => 'Qty',
    'order_email_sum' => 'Amount',

    'order_email_total_title' => 'Total to pay',
    'order_email_total_delivery_included' => 'Including delivery: :amount :currency',

    'order_email_delivery_info' => 'Delivery information',
    'order_email_delivery_pickup' => 'Pickup from our restaurant',
    'order_email_delivery_pickup_address' => '86 Ismail Street, Chișinău, Moldova',
    'order_email_delivery_pickup_hours' => 'Our working hours: ' . config('shop.work_time') . '',

    'order_email_delivery_address_label' => 'Delivery address',
    'order_email_delivery_zone_label' => 'Delivery area',
    'order_email_delivery_address_details' => 'Apt. :apartment, entrance :entrance, floor :floor',
    'order_email_delivery_address_apartment' => 'Apt. :apartment',
    'order_email_delivery_address_entrance'  => 'entrance :entrance',
    'order_email_delivery_address_floor'     => 'floor :floor',
    'order_email_delivery_address_intercom'  => 'intercom :intercom',


    'order_email_payment_method' => 'Payment method',
    'order_email_payment_cash' => 'Cash to the courier',
    'order_email_payment_card' => ' By card',

    'order_email_questions' => 'If you have any questions, you can contact us:',
    'order_email_phone' => 'Phone:',
    'order_email_email' => 'Email:',

    'order_email_footer_slogan' => 'Sushiko — always fresh rolls and tasty food.',
    'order_email_footer_thanks' => 'Thank you for choosing us!',
    'order_email_footer_sent_at' => 'Email sent at: :datetime',
];
