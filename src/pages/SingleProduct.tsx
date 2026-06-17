import React, { useState } from 'react';
import { ShieldCheck, Truck, RotateCcw } from 'lucide-react';
import { Link, useParams, useNavigate } from 'react-router-dom';

export default function SingleProduct() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [quantity, setQuantity] = useState(1);
  const [selectedSize, setSelectedSize] = useState('L');
  const [activeImage, setActiveImage] = useState(0);
  
  const images = [
    "https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=800&h=800",
    "https://images.unsplash.com/photo-1583074092657-302ef34aa246?auto=format&fit=crop&q=80&w=800&h=800"
  ];
  
  return (
    <div className="container mx-auto px-4 py-8 md:py-12">
      <nav className="text-sm text-gray-500 mb-8 font-medium">
        <Link to="/" className="hover:text-primary transition">হোম</Link>
        <span className="mx-2">/</span>
        <Link to="/shop" className="hover:text-primary transition">হেলমেট</Link>
        <span className="mx-2">/</span>
        <span className="text-dark">MT Thunder 3 SV PRO - Black Matte</span>
      </nav>

      <div className="flex flex-col md:flex-row gap-10 lg:gap-16">
        {/* Gallery */}
        <div className="w-full md:w-1/2 flex flex-col gap-4">
          <div className="w-full bg-gray-100 rounded-xl overflow-hidden aspect-square">
            <img src={images[activeImage]} className="w-full h-full object-cover hover:scale-110 transition-transform duration-500" />
          </div>
          <div className="flex gap-4 justify-center">
            {images.map((img, idx) => (
              <button 
                key={idx} 
                onClick={() => setActiveImage(idx)}
                className={`w-20 aspect-square flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden border-2 transition ${activeImage === idx ? 'border-primary' : 'border-transparent hover:border-gray-200'}`}
              >
                <img src={img} className={`w-full h-full object-cover transition ${activeImage !== idx && 'grayscale opacity-70'}`} />
              </button>
            ))}
          </div>
        </div>

        {/* Details */}
        <div className="w-full md:w-1/2">
          <div className="inline-block bg-red-100 text-red-600 font-bold px-3 py-1 rounded text-xs mb-4">-১৫% ছাড়</div>
          <h1 className="text-3xl md:text-4xl font-display font-bold text-dark mb-2">MT Thunder 3 SV PRO - Black Matte</h1>
          
          <div className="flex items-center gap-4 mb-6">
            <div className="text-yellow-400">★★★★★</div>
            <a href="#reviews" className="text-sm text-gray-500 hover:text-primary transition">(২৪ টি রিভিউ)</a>
            <span className="text-gray-300">|</span>
            <span className="text-sm text-green-600 font-bold">স্টকে আছে</span>
          </div>

          <div className="text-2xl font-bold text-primary mb-6">
            ৳ ৪,৫০০ <del className="text-lg text-gray-400 ml-2 font-normal">৳ ৫,২০০</del>
          </div>

          <p className="text-gray-600 mb-8 leading-relaxed">
            MT Thunder 3 SV PRO হেলমেটটি একটি অ্যারোডাইনামিক ডিজাইনের পলিকার্বোনেট শেল দিয়ে তৈরি। এতে সান ভাইজর (SV), দ্রুত রিলিজ বাকল এবং অ্যান্টি-স্ক্র্যাচ ভাইজর রয়েছে। 
          </p>

          <div className="mb-8">
            <h4 className="font-bold text-dark mb-3">সাইজ সিলেক্ট করুন:</h4>
            <div className="flex gap-3">
              {['M', 'L', 'XL'].map((size) => (
                <button 
                  key={size}
                  onClick={() => setSelectedSize(size)}
                  className={`w-12 h-12 rounded flex items-center justify-center font-medium transition ${
                    selectedSize === size 
                      ? 'border-2 border-primary text-primary font-bold' 
                      : 'border border-gray-200 hover:border-dark'
                  }`}
                >
                  {size}
                </button>
              ))}
            </div>
          </div>

          <div className="flex gap-4 mb-10">
            <div className="flex items-center border border-gray-200 rounded justify-between w-32 bg-white">
              <button onClick={() => setQuantity(Math.max(1, quantity - 1))} className="px-4 py-3 text-gray-500 hover:text-dark font-bold">−</button>
              <span className="font-bold">{quantity}</span>
              <button onClick={() => setQuantity(quantity + 1)} className="px-4 py-3 text-gray-500 hover:text-dark font-bold">+</button>
            </div>
            <Link to="/checkout" className="flex-grow bg-primary hover:bg-primary-dark transition text-white font-bold rounded flex items-center justify-center tracking-wide py-3 sm:py-0">
              সরাসরি অর্ডার করুন
            </Link>
          </div>

          <div className="bg-gray-50 rounded-xl p-6 flex flex-col gap-4 border border-gray-100">
            <div className="flex items-center gap-3">
              <Truck className="w-6 h-6 text-primary" />
              <div>
                <strong className="block text-sm text-dark mb-1">ফ্রি হোম ডেলিভারি</strong>
                <span className="text-xs text-gray-500">ঢাকা সিটিতে অর্ডার করলে ২-৩ দিনে ডেলিভারি</span>
              </div>
            </div>
            <div className="flex items-center gap-3">
              <RotateCcw className="w-6 h-6 text-primary" />
              <div>
                <strong className="block text-sm text-dark mb-1">৩ দিনের রিটার্ন পলিসি</strong>
                <span className="text-xs text-gray-500">সাইজ সমস্যা হলে বদলানোর সুযোগ</span>
              </div>
            </div>
            <div className="flex items-center gap-3">
              <ShieldCheck className="w-6 h-6 text-primary" />
              <div>
                <strong className="block text-sm text-dark mb-1">অরিজিনাল প্রোডাক্ট</strong>
                <span className="text-xs text-gray-500">১০০% আসল এমটি হেলমেট</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Product Information */}
      <div className="mt-16 border-t border-gray-200 pt-10">
        <h2 className="text-2xl font-bold font-heading text-dark mb-6">প্রোডাক্টের বিস্তারিত তথ্য</h2>
        <div className="bg-white rounded-xl border border-gray-100 p-6 md:p-8 shadow-sm">
          <p className="text-gray-600 leading-relaxed mb-6">
            MT Thunder 3 SV PRO হেলমেটটি পলিকার্বোনেট শেল দিয়ে তৈরি, যা রাইডারদের সর্বোচ্চ নিরাপত্তা নিশ্চিত করে। এর অ্যারোডাইনামিক ডিজাইন উচ্চ গতিতেও স্থিতিশীলতা প্রদান করে। হেলমেটের ভিতরের প্যাডিং অ্যান্টি-অ্যালার্জিক এবং সহজে খুলে ধোয়া যায়।
          </p>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">ব্র্যান্ড</span>
              <span className="w-2/3 text-dark font-medium">MT Helmets</span>
            </div>
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">মডেল</span>
              <span className="w-2/3 text-dark font-medium">Thunder 3 SV PRO</span>
            </div>
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">ধরণ</span>
              <span className="w-2/3 text-dark font-medium">ফুল ফেস হেলমেট</span>
            </div>
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">সার্টিফিকেশন</span>
              <span className="w-2/3 text-dark font-medium">DOT, ECE</span>
            </div>
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">ওজন</span>
              <span className="w-2/3 text-dark font-medium">১৫৫০ গ্রাম (± ৫০ গ্রাম)</span>
            </div>
            <div className="flex border-b border-gray-100 pb-2">
              <span className="w-1/3 text-gray-500 font-medium">ভাইজর</span>
              <span className="w-2/3 text-dark font-medium">স্ক্র্যাচ রেজিস্ট্যান্ট, পিনলক রেডি</span>
            </div>
          </div>
        </div>
      </div>

      {/* Recommended Products */}
      <div className="mt-20">
        <h2 className="text-2xl font-bold font-heading text-dark mb-6">আপনার জন্য আরও কিছু রিকমেন্ডেশন</h2>
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
          {/* Card 1 */}
          <Link to="/product/11" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
            <div className="relative aspect-square bg-gray-100 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=400&h=400" alt="Helmet" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <div className="p-4 flex flex-col flex-grow">
              <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">ফুল ফেস হেলমেট</div>
              <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Axor Apex Venomous Black</h3>
              <div className="text-xs text-yellow-400 mb-2">★★★★★</div>
              <div className="font-bold text-primary mb-3">৳ ৪,৯০০</div>
              <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
            </div>
          </Link>
          {/* Card 2 */}
          <Link to="/product/12" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
            <div className="relative aspect-square bg-gray-100 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1595286574971-11d2346764bb?auto=format&fit=crop&q=80&w=400&h=400" alt="Helmet" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <div className="p-4 flex flex-col flex-grow">
              <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">হাফ ফেস হেলমেট</div>
              <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Studds Chrome Eco</h3>
              <div className="text-xs text-yellow-400 mb-2">★★★★☆</div>
              <div className="font-bold text-primary mb-3">৳ ১,৪০০</div>
              <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
            </div>
          </Link>
          {/* Card 3 */}
          <Link to="/product/13" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
            <div className="relative aspect-square bg-gray-100 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1583074092657-302ef34aa246?auto=format&fit=crop&q=80&w=400&h=400" alt="Gloves" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <div className="p-4 flex flex-col flex-grow">
              <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">রাইডিং গ্লাভস</div>
              <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Pro Biker Half Finger Gloves</h3>
              <div className="text-xs text-yellow-400 mb-2">★★★★☆</div>
              <div className="font-bold text-primary mb-3">৳ ৪৫০</div>
              <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
            </div>
          </Link>
          {/* Card 4 */}
          <Link to="/product/14" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
            <div className="relative aspect-square bg-gray-100 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1510166249221-5a973b0ac48c?auto=format&fit=crop&q=80&w=400&h=400" alt="Jacket" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <div className="p-4 flex flex-col flex-grow">
              <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">রাইডিং জ্যাকেট</div>
              <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Scoyco Riding Jacket</h3>
              <div className="text-xs text-yellow-400 mb-2">★★★★★</div>
              <div className="font-bold text-primary mb-3">৳ ৫,৮০০</div>
              <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
            </div>
          </Link>
        </div>
      </div>
    </div>
  );
}
