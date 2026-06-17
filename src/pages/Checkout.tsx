import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';

export default function Checkout() {
  const navigate = useNavigate();
  const [quantity, setQuantity] = useState(1);
  const basePrice = 4500;
  const subtotal = quantity * basePrice;
  const deliveryCharge = 120;
  const total = subtotal + deliveryCharge;

  const handleCheckout = (e: React.FormEvent) => {
    e.preventDefault();
    navigate('/thank-you');
  }

  return (
    <div className="container mx-auto px-4 py-12 flex flex-col md:flex-row gap-12">
      {/* Billing Details */}
      <div className="w-full md:w-2/3">
        <h2 className="text-2xl font-bold font-heading text-dark mb-6 pb-4 border-b">নিচের তথ্য গুলো পূরণ করুন</h2>
        <form onSubmit={handleCheckout} className="space-y-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">পুরো নাম *</label>
              <input type="text" required className="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition" placeholder="আপনার নাম লিখুন"/>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">মোবাইল নাম্বার *</label>
              <input type="tel" required className="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition" placeholder="01XXX-XXXXXX"/>
            </div>
          </div>
          
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">পূর্ণ ঠিকানা *</label>
            <textarea required rows={3} className="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition" placeholder="বাড়ি নম্বর, রাস্তার নাম, এলাকা"></textarea>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">শহর/জেলা *</label>
              <select required className="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition bg-white">
                <option value="">সিলেক্ট করুন</option>
                <option value="dhaka">ঢাকা</option>
                <option value="chittagong">চট্টগ্রাম</option>
                <option value="sylhet">সিলেট</option>
                <option value="rajshahi">রাজশাহী</option>
              </select>
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">অতিরিক্ত নির্দেশনা (যদি থাকে)</label>
              <input type="text" className="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition" placeholder="যেমন: ডেলিভারির সময় ফোন দিবেন"/>
            </div>
          </div>
          
          <h2 className="text-2xl font-bold font-heading text-dark mb-6 pb-4 border-b mt-12">পেমেন্ট মেথড</h2>
          
          <div className="space-y-4">
            <label className="flex items-center gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-primary transition">
              <input type="radio" name="payment" className="w-5 h-5 text-primary focus:ring-primary" defaultChecked/>
              <div>
                <strong className="block text-dark mb-1">ক্যাশ অন ডেলিভারি (COD)</strong>
                <span className="text-sm text-gray-500">প্রোডাক্ট হাতে পেয়ে টাকা দিন</span>
              </div>
            </label>
            <label className="flex items-center gap-4 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-primary transition">
              <input type="radio" name="payment" className="w-5 h-5 text-primary focus:ring-primary"/>
              <div>
                <strong className="block text-dark mb-1">বিকাশ পেমেন্ট</strong>
                <span className="text-sm text-gray-500">অনলাইনে সিকিউর পেমেন্ট করুন</span>
              </div>
            </label>
          </div>

        </form>
      </div>

      {/* Order Summary */}
      <div className="w-full md:w-1/3">
        <div className="bg-gray-50 rounded-xl p-6 md:p-8 border border-gray-100 flex flex-col sticky top-24">
          <h2 className="text-2xl font-bold font-heading text-dark mb-6">অর্ডার সামারি</h2>
          
          <div className="flex items-center justify-between gap-4 mb-6">
            <div className="flex items-center gap-4">
              <div className="w-16 h-16 bg-white rounded border border-gray-200 overflow-hidden flex-shrink-0">
                <img src="https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=200&h=200" className="w-full h-full object-cover" />
              </div>
              <div className="flex-grow">
                <h4 className="text-sm font-bold text-dark w-40 truncate">MT Thunder 3 SV PRO</h4>
                <div className="text-xs text-gray-500 mb-2">সাইজ: L</div>
                
                <div className="flex items-center border border-gray-200 rounded justify-between w-24 bg-white mt-1">
                  <button type="button" onClick={() => setQuantity(Math.max(1, quantity - 1))} className="px-3 py-1 text-gray-500 hover:text-dark font-bold">−</button>
                  <span className="font-bold text-sm">{quantity.toLocaleString('bn-BD')}</span>
                  <button type="button" onClick={() => setQuantity(quantity + 1)} className="px-3 py-1 text-gray-500 hover:text-dark font-bold">+</button>
                </div>
              </div>
            </div>
            <div className="font-bold text-dark whitespace-nowrap">৳{subtotal.toLocaleString('bn-BD')}</div>
          </div>
          
          <div className="border-t border-gray-200 pt-6 space-y-4 mb-6">
            <div className="flex justify-between text-gray-600">
              <span>সাবটোটাল</span>
              <span>৳{subtotal.toLocaleString('bn-BD')}</span>
            </div>
            <div className="flex justify-between text-gray-600">
              <span>ডেলিভারি চার্জ</span>
              <span>৳{deliveryCharge.toLocaleString('bn-BD')}</span>
            </div>
            <div className="flex justify-between text-green-600 font-bold">
              <span>ডিসকাউন্ট</span>
              <span>- ৳০</span>
            </div>
          </div>
          
          <div className="border-t-2 border-dashed border-gray-200 pt-6 flex justify-between items-center mb-8">
            <span className="text-xl font-bold text-dark">সর্বমোট</span>
            <span className="text-2xl font-bold text-primary">৳{total.toLocaleString('bn-BD')}</span>
          </div>
          
          <button onClick={handleCheckout} className="w-full bg-primary hover:bg-primary-dark transition text-white font-bold py-4 rounded-lg tracking-wide shadow-lg shadow-primary/30">
            অর্ডার কনফার্ম করুন
          </button>
          
          <p className="text-center text-xs text-gray-500 mt-6">
            অর্ডার কনফার্ম করার মাধ্যমে আপনি আমাদের <Link to="/terms" className="text-primary hover:underline">শর্তাবলী</Link> ট্র্যাকিং মেনে নিচ্ছেন।
          </p>
        </div>
      </div>
    </div>
  );
}
