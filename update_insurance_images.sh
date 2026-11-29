#!/bin/bash

# تحديث مسارات شعارات شركات التأمين في InsuranceSeeder.php

cd "$(dirname "$0")"

sed -i \
  -e "s|'image' => 'storage/images/insurances/1- Medgulf.png'|'image' => 'build/assets/svg/MedGulf-VIc-g1on.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/2- Rajhe.png'|'image' => 'build/assets/svg/AlRajhi-DNFw8gfN.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/3- Alsagr.svg'|'image' => 'build/assets/svg/Sagr-Dfhh_NYE.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/4- Arabia Insurance.png'|'image' => 'build/assets/svg/SAICO-CLGyhx2Y.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/5- Liva.png'|'image' => 'build/assets/svg/AICC-C8NtWg5_.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/6- ACIG.png'|'image' => 'build/assets/svg/ACIG-DVTEvRRj.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/7- Etihad.png'|'image' => 'build/assets/svg/TUIC-BE9R2aWJ.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/8- ggi.png'|'image' => 'build/assets/svg/GGI-_LQDNdKn.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/9- Gulf Union.png'|'image' => 'build/assets/svg/GulfUnion-CUZE2AUy.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/10- Walaa.png'|'image' => 'build/assets/svg/Walaa-Dtbi7hFI.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/11- Buruj.png'|'image' => 'build/assets/svg/Buruj-D5-rqROz.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/12- malath.png'|'image' => 'build/assets/svg/Malath-pR4PSAtj.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/13- Salama.png'|'image' => 'build/assets/svg/Salama-DW3cMajK.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/14- Tawuniya.png'|'image' => 'build/assets/svg/Tawuniya-Dcj8KaEy.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/15- Walaa Takaful.png'|'image' => 'build/assets/svg/Aljazira-Takaful-DWVpN3e6.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/16- Ahleia.png'|'image' => 'build/assets/svg/SaudiEnaya-CUkV-xX2.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/17- Sanad.png'|'image' => 'build/assets/svg/UCA-gd7YYc_G.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/18- Arabian Shield.png'|'image' => 'build/assets/svg/ArabianShield-Bco5WbKI.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/19- Amana.png'|'image' => 'build/assets/svg/Amana-DyEmoByC.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/20- Salama Takaful.png'|'image' => 'build/assets/svg/Wataniya-BqcLzw-f.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/21- Trade Union.png'|'image' => 'build/assets/svg/AXA-D5Y69Muz.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/22- Bupa Arabia.png'|'image' => 'build/assets/svg/Allianz-HkMkZFwa.svg'|g" \
  -e "s|'image' => 'storage/images/insurances/23- Medgulf Takaful.png'|'image' => 'build/assets/svg/MedGulf-VIc-g1on.svg'|g" \
  database/seeders/InsuranceSeeder.php

echo "✅ تم تحديث جميع مسارات الشعارات بنجاح!"
