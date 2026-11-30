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
  ['slug'=>'rice','name'=>'Rice','sizes'=>true,'note'=>'Choose your size','vegItems'=>['Vegetable Rice'],'items'=>[['Vegetable Rice',550,800],['Egg Rice',650,950],['Fish Rice',800,1300],['Chicken Rice',800,1300],['Roast Chicken Rice',950,1500],['Seafood Rice',950,1900],['Mixed Rice',900,1700]]],
  ['slug'=>'kottu','name'=>'Kottu','sizes'=>true,'note'=>'Choose your size','vegItems'=>['Vegetable Kottu'],'items'=>[['Vegetable Kottu',550,800],['Egg Kottu',650,950],['Fish Kottu',800,1300],['Chicken Kottu',800,1300],['Roast Chicken Kottu',1000,1500]]],
  ['slug'=>'cheese-kottu','name'=>'Cheese Kottu','sizes'=>true,'note'=>'Choose your size','vegItems'=>['Vegetable Cheese Kottu'],'items'=>[['Vegetable Cheese Kottu',700,1100],['Egg Cheese Kottu',900,1350],['Chicken Cheese Kottu',1100,1800]]],
  ['slug'=>'noodles','name'=>'Noodles','sizes'=>true,'note'=>'Choose your size','vegItems'=>['Vegetable Noodles'],'items'=>[['Vegetable Noodles',550,750],['Egg Noodles',650,950],['Chicken Noodles',900,1500],['Seafood Noodles',1500,1950]]],
  ['slug'=>'rice-curry','name'=>'Rice & Curry','sizes'=>true,'note'=>'Choose your size','vegItems'=>['Vegetable Rice & Curry'],'items'=>[['Vegetable Rice & Curry',350,450],['Egg Rice & Curry',400,500],['Fish Rice & Curry',450,550],['Chicken Rice & Curry',500,650],['Devilled Chicken & Curry',550,700]]],
  ['slug'=>'sides','name'=>'Side Dishes','note'=>'Available after 5.30 p.m.','vegItems'=>['Vegetable Mushroom Cup'],'items'=>[['Vegetable Mushroom Cup',300],['Chicken Devilled Cup',450],['Crispy Chicken',400]]],
  ['slug'=>'mojito','name'=>'Mojito','note'=>'','items'=>[['Classic Mint Mojito',500],['Strawberry Mojito',550],['Black Currant Mojito',600],['Blueberry Mojito',550],['Watermelon Mojito',500],['Grape Mojito',600]]],
  ['slug'=>'beverages','name'=>'Beverages','note'=>'','groups'=>[
   ['name'=>'Cold','items'=>[['Coca Cola','from 100'],['Sprite','from 100'],['Fanta','from 100']]],
   ['name'=>'Hot','items'=>[['Nescafe',120],['Tea',140],['Milo',140],['Cardamom Tea',130]]],
  ]],
 ],
 'specials' => [
  ['img'=>'special-seven','tag'=>'Saturday & Sunday','title'=>'Seven Way Special','items'=>['One-Side Rice','One-Side Kottu','3 Drumsticks','3 Jumbo Sausages'],'price'=>'Rs. 2,800/-'],
  ['img'=>'special-friday','tag'=>'Friday Night','title'=>'Friday Night Special','items'=>['Full Chicken','4 Parata','Tomato Sauce & Mayonnaise'],'price'=>'Rs. 2,200/-'],
  ['img'=>'special-biryani','tag'=>'Saturday Night','title'=>'Biryani for 2 Persons','items'=>['1/4 Chicken','2 Eggs','1 × 250 ml Coca-Cola (free)'],'price'=>'Rs. 1,800/-'],
  ['img'=>'special-biryani','tag'=>'Saturday Night','title'=>'Biryani for 3 Persons','items'=>['1/2 Chicken','4 Eggs','1 × 400 ml Coca-Cola (free)'],'price'=>'Rs. 2,900/-'],
  ['img'=>'special-nasi','tag'=>'Sunday Night','title'=>'Nasi Goreng for 2 Persons','items'=>['1/4 Chicken mixed with rice','2 Eggs','1 × 250 ml Coca-Cola (free)'],'price'=>'Rs. 1,900/-'],
  ['img'=>'special-nasi','tag'=>'Sunday Night','title'=>'Nasi Goreng for 4 Persons','items'=>['1/2 Chicken mixed with rice','4 Eggs','1 × 400 ml Coca-Cola (free)'],'price'=>'Rs. 2,600/-'],
 ],
];
