<?php
// ===== EDIT THIS FILE TO CHANGE TEXT, PRICES AND SPECIALS =====
return [
 'site' => [
  'name' => 'Seven Way Restaurant',
  'address' => '164, Main Street, Baththaramulla',
  'phone' => '077 329 7722',
  'tel' => '+94773297722',
 ],
 'menu' => [
  ['slug'=>'rice','name'=>'Rice','note'=>'','items'=>[['Vegetable Rice',550],['Egg Rice',650],['Fish Rice',800],['Chicken Rice',800],['Roast Chicken Rice',950],['Seafood Rice',950],['Mixed Rice',900]]],
  ['slug'=>'kottu','name'=>'Kottu','note'=>'','items'=>[['Vegetable Kottu',550],['Egg Kottu',650],['Fish Kottu',800],['Chicken Kottu',800],['Roast Chicken Kottu',950]]],
  ['slug'=>'cheese-kottu','name'=>'Cheese Kottu','note'=>'','items'=>[['Vegetable Cheese Kottu',550],['Egg Cheese Kottu',650],['Chicken Cheese Kottu',800]]],
  ['slug'=>'noodles','name'=>'Noodles','note'=>'','items'=>[['Vegetable Noodles',550],['Egg Noodles',650],['Chicken Noodles',800],['Seafood Noodles',800]]],
  ['slug'=>'rice-curry','name'=>'Rice & Curry','note'=>'Normal / Large','items'=>[['Vegetable Rice & Curry',350,450],['Egg Rice & Curry',400,500],['Fish Rice & Curry',450,550],['Chicken Rice & Curry',500,650],['Devilled Chicken & Curry',550,700]]],
  ['slug'=>'sides','name'=>'Side Dishes','note'=>'Available after 5.30 p.m.','items'=>[['Vegetable Mushroom Cup',300],['Chicken Devilled Cup',450],['Crispy Chicken',400]]],
  ['slug'=>'mojito','name'=>'Mojito','note'=>'','items'=>[['Classic Mint Mojito',500],['Strawberry Mojito',550],['Black Currant Mojito',600],['Blueberry Mojito',550],['Watermelon Mojito',500],['Grape Mojito',600]]],
  ['slug'=>'beverages','name'=>'Beverages','note'=>'','items'=>[['Coca Cola','from 100'],['Sprite','from 100'],['Fanta','from 100'],['Nescafe',120],['Tea',140],['Milo',140],['Cardamom Tea',130]]],
 ],
 'specials' => [
  ['img'=>'special-seven','tag'=>'Every day','title'=>'Seven Way Special','items'=>['1/4 Chicken','2 Eggs','250 ml Coca-Cola (free)'],'price'=>''],
  ['img'=>'special-friday','tag'=>'Friday night','title'=>'Friday Night Special','items'=>['1/2 Chicken','4 Eggs','400 ml Coca-Cola (free)'],'price'=>''],
  ['img'=>'special-biryani','tag'=>'Saturday night','title'=>'Biryani Night','items'=>['Biryani for 2 persons','Biryani for 4 persons'],'price'=>''],
  ['img'=>'special-nasi','tag'=>'Sunday night','title'=>'Nasi Goreng Night','items'=>['Chicken Nasi Goreng - Normal','Chicken Nasi Goreng - Large','Nasi Goreng for 4 persons'],'price'=>''],
 ],
];
