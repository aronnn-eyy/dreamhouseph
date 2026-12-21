<?php
const IMG = 'https://dreamhouseph.com/wp-content/uploads/';
const SITE = [
  'name'=>'Dream House PH','tag'=>'Para sa Pamilya, Para sa Pangarap',
  'phone'=>'0998 850 3714','tel'=>'+639988503714','email'=>'rmarbella.antel@gmail.com',
  'fb'=>'https://www.facebook.com/share/1CUrNdGbCA/',
  'admin_password'=>'change-me-now', // change this (or set the DHPH_ADMIN_PASSWORD environment variable)
];
/* Videos: add ['Title','https://www.youtube.com/embed/VIDEO_ID'] (YouTube or Facebook embed URLs). */
$VIDEOS = [];
$PROJECTS = [
 'antel-grand-village'=>[
  'name'=>'Antel Grand Village','dev'=>'Antel Land','loc'=>'General Trias, Cavite','size'=>'~170 hectares',
  'hero'=>IMG.'2026/03/antel-grand-village-full-areal-view.jpg',
  'intro'=>'A master-planned township by Antel Land, designed by Palafox and Associates, with multiple gated villages, resort-style amenities and a commercial district.',
  'body'=>['Eight gated residential villages sit beside a thriving commercial district, so daily errands and weekend leisure are close together. Each village has its own architectural character, from Mediterranean-inspired to modern contemporary.',
   'Seven communities are already established: Grand Forbes, Grand Oakridge, Grand Pasadena, Grand Catalina, Grand Cedarcrest, Grand Meadows and Grand Broadmore. At the center are the clubhouse and water park.',
   'Grand Riverdale is the final village: nine hectares with wide roads, open courtyards, green spaces and spacious lots.'],
  'villages'=>['Grand Forbes','Grand Oakridge','Grand Pasadena','Grand Catalina','Grand Cedarcrest','Grand Meadows','Grand Broadmore','Grand Riverdale'],
  'amenities'=>['Clubhouse','Water park and pools','Ballroom','Gym','Commercial district','Gated villages'],
  'gallery'=>[IMG.'2026/03/antel-grand-village-ballroom-image.jpg',IMG.'2026/03/antel-grand-village-home-areal-view880.jpg',IMG.'2026/03/antel-grand-village-amenities-clubhouse-exterior-image.jpg',IMG.'2026/03/antel-grand-village-home-image2.jpg',IMG.'2026/03/antel-grand-village-amenities-gym-area-image.jpg',IMG.'2026/03/antel-grand-village-amenities-reception-area-image.jpg'],
  'map'=>'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3864.2678442982647!2d120.8860701!3d14.4117173!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33962cd0c8a3f1fb%3A0x6c3deda7414b2418!2sAntel%20Grand%20Village%2C%20Blk%208%20Lot%2066%20Galicia%20St%2C%20General%20Trias%2C%204106%20Cavite%2C%20Philippines!5e0!3m2!1sen!2sca!4v1773499551989!5m2!1sen!2sca',
  'reviews'=>[['Jonathan L.','One of the better pool complexes I have been to. The water is warm and always clean, and the mini beach is great for kids.'],['Mildred L.','Very clean and beautiful place. Gives you the vibes of a first class vacation resort.'],['Jessica C.','Really good for families. The pools are shallow, so they suit kids, and it is perfect for photoshoots.']]],
 'anyana'=>[
  'name'=>'Anyana Tanza','dev'=>'Anyana Development Corporation','loc'=>'Tanza, Cavite','size'=>'Master-planned township',
  'hero'=>IMG.'2026/03/anyana-full-arial-view-with-label.jpg',
  'intro'=>'A master-planned township with sustainable design, spacious layouts and lifestyle amenities for every stage of family life.',
  'body'=>['Anyana Tanza has multiple residential villages, each with its own charm: modern contemporary homes and open-concept lots you can personalize.','Lush green spaces, wide roads and community parks give children room to play and neighbors room to connect. Retail, schools and essential services are close by.'],
  'villages'=>[],
  'amenities'=>['Gated, secure communities','Parks and playgrounds','Clubhouse and leisure facilities','Jogging paths and green corridors','Retail and convenience centers'],
  'nearby'=>['Tanza Town Center, nearby malls and retail','Leading local and international schools','Main highways and public transportation','Hospitals and clinics'],
  'gallery'=>[IMG.'2026/03/antel-anyana-home-image1.jpg',IMG.'2026/03/anyana-tanza-outdoor-park.jpg',IMG.'2026/03/anyana-pool-areal-view880.jpg',IMG.'2026/03/anyana-tanza-clubhouse2.jpg',IMG.'2026/03/anyana-propertyguru-award.jpg'],
  'map'=>'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3864.8505222123813!2d120.85412049999998!3d14.3780591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33962b4358866621%3A0xb5041c319109b663!2sAntel%20Land%20%26%20Anyana%20%2F%20Madrinal!5e0!3m2!1sen!2sca!4v1773527190112!5m2!1sen!2sca',
  'reviews'=>[['Dean H.','From the first meeting they were friendly, professional and patient. They explained everything clearly and answered all my questions.'],['Enzo F.','Truly outstanding service. They made the entire process smooth and stress-free.'],['Angel C.','The community is great! Hope to buy property here soon.']]],
];
// Florida specs could not be loaded from the source site: fill in beds/baths when confirmed.
$MODELS = [
 'paris'=>['Paris','antel-grand-village',3,3,['Kitchen','Dining area','Living area','Den / guest room','Carport','Lanai','Service area'],IMG.'2015/02/paris-model_antel-grand-village-thumb.jpg'],
 'tokyo'=>['Tokyo','anyana',3,2,['Kitchen','Dining area','Living area','Den / guest room','Carport','Service area'],IMG.'2026/03/tokyo-model_anyana-thumb.jpg'],
 'new-york'=>['New York','anyana',3,3,['Kitchen','Dining area','Living area','Den / guest room','Carport','Service area'],IMG.'2026/03/newyork-model_anyana-thumb.jpg'],
 'florida'=>['Florida','antel-grand-village',null,null,[],IMG.'2015/02/florida-model_antel-grand-village-thumb.jpg'],
 'nevada'=>['Nevada','antel-grand-village',3,3,['Kitchen','Dining area','Living area','Den / guest room','Carport','Service area'],IMG.'2015/02/nevada-model_antel-grand-village-thumb.jpg'],
 'california'=>['California','antel-grand-village',4,3,['Kitchen','Dining area','Living area','Den / guest room','Carport','Service area'],IMG.'2015/02/california-model_antel-grand-village-thumb.jpg'],
];
$FAQ = [
 ['Who is Dream House PH for?','First-time homebuyers, growing families, OFWs investing back home, and property investors.'],
 ['Which developments can I explore?','Antel Grand Village in General Trias and Anyana Tanza, both in Cavite. More projects will be added.'],
 ['How do I see prices and payment terms?','Send an inquiry with the model you like. We will reply with current prices, availability and payment options.'],
 ['Can I buy from abroad?','Yes. Many buyers are OFWs. We can walk you through the process remotely.'],
];
