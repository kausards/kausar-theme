import { Link } from 'react-router-dom';
import { ShieldCheck } from 'lucide-react';

export default function ThankYou() {
  return (
    <div className="container mx-auto px-4 py-24 flex items-center justify-center">
      <div className="max-w-2xl w-full bg-white rounded-2xl border border-gray-100 shadow-xl p-10 md:p-16 text-center">
        <div className="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-8">
          <ShieldCheck className="w-12 h-12" />
        </div>
        
        <h1 className="text-4xl font-display font-bold text-dark mb-4 tracking-tight">আপনার অর্ডার সফল হয়েছে!</h1>
        <p className="text-gray-500 mb-8 max-w-lg mx-auto leading-relaxed">
          ধন্যবাদ! আপনার অর্ডারটি সফলভাবে রিসিভ করা হয়েছে। আমরা দ্রুতই আপনার সাথে যোগাযোগ করে প্রডাক্ট ডেলিভারির ব্যবস্থা করব।
        </p>

        <div className="bg-gray-50 rounded-xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 mb-12 border border-gray-100">
          <div>
            <span className="block text-sm text-gray-500 mb-1">অর্ডার নম্বর</span>
            <strong className="text-xl text-dark font-mono">#ORD-998273</strong>
          </div>
          <div className="hidden md:block w-px h-12 bg-gray-200"></div>
          <div>
            <span className="block text-sm text-gray-500 mb-1">সর্বমোট পেমেন্ট</span>
            <strong className="text-xl text-primary font-bold">৳ ৪,৬২০</strong>
          </div>
          <div className="hidden md:block w-px h-12 bg-gray-200"></div>
          <div>
            <span className="block text-sm text-gray-500 mb-1">পেমেন্ট মেথড</span>
            <strong className="text-xl text-dark">Cash on Delivery</strong>
          </div>
        </div>

        <Link to="/" className="inline-block bg-dark hover:bg-black transition text-white font-bold py-4 px-10 rounded-lg tracking-wide">
          হোম পেজে ফিরে যান
        </Link>
      </div>
    </div>
  );
}
