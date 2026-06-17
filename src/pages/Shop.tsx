import React from 'react';
import { Link, useNavigate } from 'react-router-dom';

export default function Shop() {
  const navigate = useNavigate();
  const [currentPage, setCurrentPage] = React.useState(1);

  return (
    <div className="container mx-auto px-4 py-12">
      <div className="flex flex-col md:flex-row gap-8">
        {/* Sidebar Filter (Mock) */}
        <aside className="w-full md:w-64 flex-shrink-0">
          <div className="bg-white border text-dark border-gray-100 rounded-xl p-6 shadow-sm sticky top-24">
            <h3 className="font-bold text-lg mb-4 pb-4 border-b">ক্যাটাগরি</h3>
            <ul className="space-y-3 mb-8">
              <li><label className="flex items-center gap-3 cursor-pointer"><input type="checkbox" className="w-4 h-4 text-primary rounded" defaultChecked/> <span>ফুল ফেস হেলমেট</span></label></li>
              <li><label className="flex items-center gap-3 cursor-pointer"><input type="checkbox" className="w-4 h-4 text-primary rounded"/> <span>হাফ ফেস হেলমেট</span></label></li>
              <li><label className="flex items-center gap-3 cursor-pointer"><input type="checkbox" className="w-4 h-4 text-primary rounded"/> <span>মড্যুলার হেলমেট</span></label></li>
              <li><label className="flex items-center gap-3 cursor-pointer"><input type="checkbox" className="w-4 h-4 text-primary rounded" defaultChecked/> <span>রাইডিং জ্যাকেট</span></label></li>
            </ul>

            <h3 className="font-bold text-lg mb-4 pb-4 border-b">প্রাইস রেঞ্জ</h3>
            <div className="space-y-4">
              <input type="range" className="w-full" min="500" max="25000" />
              <div className="flex justify-between text-sm text-gray-500 font-medium font-mono">
                <span>৳ ৫০০</span>
                <span>৳ ২৫,০০০</span>
              </div>
            </div>
            
            <button className="w-full bg-dark text-white py-2 rounded mt-6 font-medium">ফিল্টার করুন</button>
          </div>
        </aside>

        {/* Main Content */}
        <div className="flex-grow">
          <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
            <h1 className="text-3xl font-display font-bold text-dark">সব প্রোডাক্টস</h1>
            <select className="border border-gray-200 text-dark rounded px-4 py-2 bg-white outline-none focus:border-primary w-full sm:w-auto">
              <option>নতুন প্রোডাক্টস</option>
              <option>প্রাইস (কম থেকে বেশি)</option>
              <option>প্রাইস (বেশি থেকে কম)</option>
              <option>পপুলার</option>
            </select>
          </div>

          <div className="grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            {/* Array of products */}
            {[
              { id: 1, title: 'MT Thunder 3 SV PRO - Black Matte', price: '৪, ৫০০', img: 'https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=400&h=400', cat: 'ফুল ফেস হেলমেট', discount: '-১৫% ছাড়' },
              { id: 2, title: 'Scoyco MC29 Full Finger Gloves', price: '১, ২০০', img: 'https://images.unsplash.com/photo-1583074092657-302ef34aa246?auto=format&fit=crop&q=80&w=400&h=400', cat: 'রাইডিং গ্লাভস' },
              { id: 3, title: 'Nero Mesh Summer Riding Jacket', price: '৬, ৫০০', img: 'https://images.unsplash.com/photo-1510166249221-5a973b0ac48c?auto=format&fit=crop&q=80&w=400&h=400', cat: 'রাইডিং জ্যাকেট', stockOut: true },
              { id: 4, title: 'Motul 7100 10W40 100% Synthetic', price: '১, ৩৫০', img: 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&q=80&w=400&h=400', cat: 'ইঞ্জিন অয়েল' },
              { id: 5, title: 'Studds Marshall Open Face Helmet', price: '১, ৮৫০', img: 'https://images.unsplash.com/photo-1595286574971-11d2346764bb?auto=format&fit=crop&q=80&w=400&h=400', cat: 'হাফ ফেস হেলমেট' },
              { id: 6, title: 'Pro Biker Speed Racing Boots', price: '৩, ৬০০', img: 'https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?auto=format&fit=crop&q=80&w=400&h=400', cat: 'রাইডিং বুটস', discount: '-১০% ছাড়' },
              { id: 7, title: 'Waterproof Riding Backpack 30L', price: '২, ২০০', img: 'https://images.unsplash.com/photo-1629237466185-3daac22ce87f?auto=format&fit=crop&q=80&w=400&h=400', cat: 'অ্যাক্সেসরিজ', stockOut: true },
              { id: 8, title: 'Motul Chain Lube Factory Line (C4)', price: '৮৫০', img: 'https://images.unsplash.com/photo-1610641196434-586bc1363690?auto=format&fit=crop&q=80&w=400&h=400', cat: 'মেইনটেন্যান্স' }
            ].map((prod) => (
              <Link to={`/product/${prod.id}`} key={prod.id} className="group bg-white border border-gray-100 rounded-lg overflow-hidden transition-all hover:shadow-xl hover:border-primary flex flex-col cursor-pointer block">
                <div className="relative aspect-square bg-gray-100 overflow-hidden">
                  <img src={prod.img} loading="lazy" alt={prod.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                  {prod.discount && <span className="absolute top-2 left-2 bg-red-500 text-white text-[11px] font-bold px-2 py-1 rounded">{prod.discount}</span>}
                  {prod.stockOut && <span className="absolute top-2 left-2 bg-gray-800 text-white text-[11px] font-bold px-2 py-1 rounded">স্টক আউট</span>}
                  {prod.stockOut && <div className="absolute inset-0 bg-white/20"></div>}
                </div>
                <div className="p-4 flex flex-col flex-grow">
                  <div className="text-[11px] text-gray-500 mb-1 uppercase tracking-wider font-semibold">{prod.cat}</div>
                  <h3 className="text-sm font-heading font-medium text-dark leading-snug mb-2 line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">{prod.title}</h3>
                  <div className="font-bold text-primary mb-3">৳ {prod.price}</div>
                  {prod.stockOut ? (
                    <button disabled className="mt-auto w-full bg-gray-200 text-gray-500 text-sm font-medium py-2 rounded cursor-not-allowed">স্টক আউট</button>
                  ) : (
                    <button className="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white text-sm font-medium py-2 rounded transition" onClick={(e)=>{e.preventDefault(); window.dispatchEvent(new CustomEvent('openCart'));}}>কার্টে যোগ করুন</button>
                  )}
                </div>
              </Link>
            ))}
          </div>
          
          <div className="mt-12 flex justify-center">
            <nav className="flex items-center gap-2">
              <button onClick={() => setCurrentPage(Math.max(1, currentPage - 1))} className={`w-10 h-10 flex items-center justify-center rounded border transition ${currentPage === 1 ? 'border-gray-100 text-gray-300 cursor-not-allowed' : 'border-gray-200 text-gray-400 hover:text-dark hover:border-dark'}`}>←</button>
              {[1, 2, 3].map(page => (
                <button 
                  key={page} 
                  onClick={() => setCurrentPage(page)}
                  className={`w-10 h-10 flex items-center justify-center rounded border transition ${currentPage === page ? 'bg-primary border-primary text-white font-bold' : 'border-gray-200 text-dark hover:border-primary hover:text-primary'}`}
                >
                  {page}
                </button>
              ))}
              <button onClick={() => setCurrentPage(Math.min(3, currentPage + 1))} className={`w-10 h-10 flex items-center justify-center rounded border transition ${currentPage === 3 ? 'border-gray-100 text-gray-300 cursor-not-allowed' : 'border-gray-200 text-gray-400 hover:text-dark hover:border-dark'}`}>→</button>
            </nav>
          </div>
        </div>
      </div>
    </div>
  );
}
