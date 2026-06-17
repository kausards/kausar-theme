import React from 'react';
import { ShieldCheck, Truck, RotateCcw } from 'lucide-react';
import { Link, useNavigate } from 'react-router-dom';

export default function Home() {
  const navigate = useNavigate();

  return (
    <div className="container mx-auto px-4 py-12">
      {/* Hero Section */}
      <div className="relative overflow-hidden text-center mb-12 py-24 rounded-2xl border border-gray-100 px-4 shadow-[inset_0_0_40px_rgba(0,0,0,0.02)]">
        {/* Background Image - Change the src below to use your own image */}
        <img 
          src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&q=80&w=2000" 
          alt="Hero Background" 
          className="absolute inset-0 w-full h-full object-cover z-0 opacity-40"
        />
        <div className="absolute inset-0 bg-gradient-to-r from-gray-900/80 to-gray-900/40 z-10" />
        <div className="relative z-20">
          <h1 className="text-4xl md:text-5xl font-heading font-bold text-white mb-4">জনপ্রিয় হেলমেট কালেকশন</h1>
          <p className="text-gray-200 max-w-2xl mx-auto mb-8 text-sm md:text-base leading-relaxed">
            নিরাপত্তা এবং স্টাইল, দুটোই একসাথে। আমাদের লেটেস্ট বাইক গিয়ার এক্সপ্লোর করুন।
          </p>
          <Link to="/shop" className="bg-primary hover:bg-primary-dark transition text-white px-8 py-3 rounded-lg font-medium tracking-wide inline-block shadow-lg">
            শপ নাউ (Shop Now)
          </Link>
        </div>
      </div>

      {/* USPs Section */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <div className="bg-white p-6 rounded-xl border border-gray-100 flex items-center gap-4 hover:border-primary/30 transition-colors shadow-sm">
          <div className="bg-primary/10 p-4 rounded-full text-primary">
            <Truck className="w-8 h-8" />
          </div>
          <div>
            <h4 className="font-bold text-dark mb-1 text-lg">সারা দেশে ডেলিভারি</h4>
            <p className="text-sm text-gray-500">দ্রুত এবং নিরাপদ হোম ডেলিভারি</p>
          </div>
        </div>
        <div className="bg-white p-6 rounded-xl border border-gray-100 flex items-center gap-4 hover:border-primary/30 transition-colors shadow-sm">
          <div className="bg-primary/10 p-4 rounded-full text-primary">
            <ShieldCheck className="w-8 h-8" />
          </div>
          <div>
            <h4 className="font-bold text-dark mb-1 text-lg">অরিজিনাল প্রোডাক্ট</h4>
            <p className="text-sm text-gray-500">১০০% অথেনটিক গিয়ার গ্যারান্টি</p>
          </div>
        </div>
        <div className="bg-white p-6 rounded-xl border border-gray-100 flex items-center gap-4 hover:border-primary/30 transition-colors shadow-sm">
          <div className="bg-primary/10 p-4 rounded-full text-primary">
            <RotateCcw className="w-8 h-8" />
          </div>
          <div>
            <h4 className="font-bold text-dark mb-1 text-lg">ইজি রিটার্ন পলিসি</h4>
            <p className="text-sm text-gray-500">৩ দিনের সহজ রিপ্লেসমেন্ট</p>
          </div>
        </div>
      </div>

      {/* Categories Section */}
      <div className="mb-16">
        <div className="flex items-center justify-between mb-6">
          <h2 className="text-2xl font-bold font-heading text-dark">জনপ্রিয় ক্যাটাগরি</h2>
        </div>
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
          <Link to="/shop" className="group relative rounded-xl overflow-hidden aspect-[4/3] cursor-pointer block">
            <img src="https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=400&h=300" alt="হেলমেট" className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div className="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent flex items-end p-6">
              <h3 className="text-white font-bold text-xl uppercase tracking-wide">হেলমেট</h3>
            </div>
          </Link>
          <Link to="/shop" className="group relative rounded-xl overflow-hidden aspect-[4/3] cursor-pointer block">
            <img src="https://images.unsplash.com/photo-1510166249221-5a973b0ac48c?auto=format&fit=crop&q=80&w=400&h=300" alt="জ্যাকেট" className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div className="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent flex items-end p-6">
              <h3 className="text-white font-bold text-xl uppercase tracking-wide">জ্যাকেট</h3>
            </div>
          </Link>
          <Link to="/shop" className="group relative rounded-xl overflow-hidden aspect-[4/3] cursor-pointer block">
            <img src="https://images.unsplash.com/photo-1583074092657-302ef34aa246?auto=format&fit=crop&q=80&w=400&h=300" alt="গ্লাভস" className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div className="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent flex items-end p-6">
              <h3 className="text-white font-bold text-xl uppercase tracking-wide">গ্লাভস</h3>
            </div>
          </Link>
          <Link to="/shop" className="group relative rounded-xl overflow-hidden aspect-[4/3] cursor-pointer block">
            <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=400&h=300" alt="অ্যাক্সেসরিজ" className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
            <div className="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent flex items-end p-6">
              <h3 className="text-white font-bold text-xl uppercase tracking-wide">অ্যাক্সেসরিজ</h3>
            </div>
          </Link>
        </div>
      </div>

      {/* Product Grid */}
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold font-heading text-dark">নতুন প্রোডাক্টস</h2>
        <Link to="/shop" className="text-sm text-primary font-medium hover:underline">সব দেখুন →</Link>
      </div>
      
      <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        {/* Card 1 */}
        <Link to="/product/1" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
          <div className="relative aspect-square bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=400&h=400" loading="lazy" alt="Helmet" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            <span className="absolute top-2 left-2 bg-red-500 text-white text-[11px] font-bold px-2 py-1 rounded">-১৫% ছাড়</span>
          </div>
          <div className="p-4 flex flex-col flex-grow">
            <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">ফুল ফেস হেলমেট</div>
            <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">MT Thunder 3 SV PRO - Black Matte</h3>
            <div className="text-xs text-yellow-400 mb-2">★★★★★ <span className="text-gray-400 ml-1">(২৪)</span></div>
            <div className="font-bold text-primary mb-3">৳ ৪,৫০০ <del className="text-gray-400 text-xs ml-1">৳ ৫,২০০</del></div>
            <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
          </div>
        </Link>
        {/* Card 2 */}
        <Link to="/product/2" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
          <div className="relative aspect-square bg-gray-100 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1583074092657-302ef34aa246?auto=format&fit=crop&q=80&w=400&h=400" loading="lazy" alt="Gloves" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          </div>
          <div className="p-4 flex flex-col flex-grow">
            <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">রাইডিং গ্লাভস</div>
            <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Scoyco MC29 Full Finger Gloves</h3>
            <div className="text-xs text-yellow-400 mb-2">★★★★☆ <span className="text-gray-400 ml-1">(১২)</span></div>
            <div className="font-bold text-primary mb-3">৳ ১,২০০</div>
            <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
          </div>
        </Link>
      </div>

      <div className="mt-20">
        <div className="bg-dark rounded-2xl overflow-hidden shadow-xl mb-10 p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8 relative">
          <div className="absolute top-0 left-0 w-2 h-full bg-primary"></div>
          <div>
            <div className="inline-block bg-red-500 text-white font-bold px-3 py-1 rounded-full text-sm mb-4 animate-pulse">FLASH SALE - 30% OFF</div>
            <h2 className="text-3xl md:text-4xl font-display font-bold text-white mb-2 leading-tight">প্রিমিয়াম রাইডিং গিয়ার সেলে ধামাকা!</h2>
            <p className="text-gray-400 max-w-lg">অফার শেষ হওয়ার আগেই আপনার পছন্দের গিয়ার অর্ডার করুন।</p>
          </div>
          
          <div className="flex gap-4">
            <div className="bg-white/10 rounded-lg p-4 text-center min-w-[80px] border border-white/5">
              <div className="text-3xl font-bold text-white mb-1">০২</div>
              <div className="text-xs text-gray-400 uppercase tracking-widest font-bold">দিন</div>
            </div>
            <div className="text-white font-bold text-3xl self-start mt-2">:</div>
            <div className="bg-white/10 rounded-lg p-4 text-center min-w-[80px] border border-white/5">
              <div className="text-3xl font-bold text-white mb-1">১৪</div>
              <div className="text-xs text-gray-400 uppercase tracking-widest font-bold">ঘণ্টা</div>
            </div>
            <div className="text-white font-bold text-3xl self-start mt-2">:</div>
            <div className="bg-white/10 rounded-lg p-4 text-center min-w-[80px] border border-primary/30">
              <div className="text-3xl font-bold text-primary mb-1">৪৫</div>
              <div className="text-xs text-primary/80 uppercase tracking-widest font-bold">মিনিট</div>
            </div>
          </div>
        </div>

        <div className="flex items-center justify-between mb-6">
          <h2 className="text-2xl font-bold font-heading text-dark">সব প্রোডাক্টস (All Products)</h2>
        </div>
        
        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
          {/* Card 5 */}
          <Link to="/product/5" className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
            <div className="relative aspect-square bg-gray-100 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1595286574971-11d2346764bb?auto=format&fit=crop&q=80&w=400&h=400" loading="lazy" alt="Helmet" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <div className="p-4 flex flex-col flex-grow">
              <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">হাফ ফেস হেলমেট</div>
              <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">Studds Marshall Open Face Helmet</h3>
              <div className="text-xs text-yellow-400 mb-2">★★★★☆ <span className="text-gray-400 ml-1">(৪৫)</span></div>
              <div className="font-bold text-primary mb-3">৳ ১,৮৫০</div>
              <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
            </div>
          </Link>
        </div>
      </div>
    </div>
  );
}
