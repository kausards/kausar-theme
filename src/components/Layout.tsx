import { useState } from 'react';
import { Outlet, Link, useNavigate } from 'react-router-dom';
import { ShoppingCart, Search, User, Menu, X, Trash2 } from 'lucide-react';

export default function Layout() {
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isCartOpen, setIsCartOpen] = useState(false);
  const navigate = useNavigate();

  React.useEffect(() => {
    const handleOpenCart = () => setIsCartOpen(true);
    window.addEventListener('openCart', handleOpenCart);
    return () => window.removeEventListener('openCart', handleOpenCart);
  }, []);

  const handleCheckoutClick = () => {
    setIsCartOpen(false);
    navigate('/checkout');
  };

  return (
    <div className="min-h-screen flex flex-col">
      {/* Side Cart Drawer */}
      {isCartOpen && (
        <>
          <div className="fixed inset-0 bg-dark/50 z-50 transition-opacity" onClick={() => setIsCartOpen(false)}></div>
          <div className="fixed top-0 right-0 h-full w-full sm:w-96 bg-white z-50 shadow-2xl flex flex-col transform transition-transform">
            <div className="p-6 border-b border-gray-100 flex items-center justify-between">
              <h2 className="text-xl font-bold font-heading text-dark">শপিং কার্ট</h2>
              <button onClick={() => setIsCartOpen(false)} className="text-gray-400 hover:text-dark transition">
                <X className="w-6 h-6" />
              </button>
            </div>
            
            <div className="flex-grow p-6 overflow-y-auto">
              {/* Mock Cart Items */}
              <div className="flex gap-4 border-b border-gray-100 pb-4 mb-4">
                <div className="w-20 h-20 bg-gray-100 rounded border border-gray-200 overflow-hidden flex-shrink-0">
                  <img src="https://images.unsplash.com/photo-1557121703-e2f6944e9766?auto=format&fit=crop&q=80&w=200&h=200" className="w-full h-full object-cover" />
                </div>
                <div className="flex-grow">
                  <div className="flex justify-between items-start">
                    <h4 className="text-sm font-bold text-dark w-40 truncate">MT Thunder 3 SV PRO</h4>
                    <button className="text-gray-400 hover:text-red-500"><Trash2 className="w-4 h-4" /></button>
                  </div>
                  <div className="text-xs text-gray-500 mb-2 mt-1">সাইজ: L</div>
                  <div className="flex items-center justify-between">
                    <div className="flex items-center border border-gray-200 rounded justify-between w-20 bg-white">
                      <button type="button" className="px-2 py-1 text-gray-500 hover:text-dark font-bold">−</button>
                      <span className="font-bold text-sm">1</span>
                      <button type="button" className="px-2 py-1 text-gray-500 hover:text-dark font-bold">+</button>
                    </div>
                    <div className="font-bold text-primary">৳ ৪,৫০০</div>
                  </div>
                </div>
              </div>
            </div>

            <div className="p-6 border-t border-gray-100 bg-gray-50">
              <div className="flex justify-between mb-4 text-dark font-bold">
                <span>সাবটোটাল</span>
                <span className="text-primary">৳ ৪,৫০০</span>
              </div>
              <p className="text-xs text-gray-500 mb-4 pb-4 border-b border-gray-200">ডেলিভারি চার্জ চেকআউট পেইজে হিসাব করা হবে।</p>
              <button 
                onClick={handleCheckoutClick}
                className="w-full bg-primary hover:bg-primary-dark transition text-white font-bold py-3 rounded tracking-wide"
              >
                চেকআউট করুন
              </button>
            </div>
          </div>
        </>
      )}

      {/* Header */}
      <header className="bg-white border-b sticky top-0 z-50">
        <div className="container mx-auto px-4 py-4 flex items-center justify-between">
          <div className="flex items-center gap-4">
            <button 
              className="md:hidden text-2xl text-dark"
              onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
            >
              {isMobileMenuOpen ? <X /> : <Menu />}
            </button>
            <Link to="/" className="text-3xl font-display font-bold text-dark tracking-tight" onClick={() => setIsMobileMenuOpen(false)}>MOTOGEAR</Link>
          </div>
          
          <nav className="hidden md:flex gap-8 font-heading font-medium text-dark">
            <Link to="/" className="hover:text-primary transition">হোম</Link>
            <Link to="/shop" className="hover:text-primary transition">শপ</Link>
            <Link to="/shop" className="hover:text-primary transition">হেলমেট</Link>
            <Link to="/shop" className="hover:text-primary transition">জ্যাকেট</Link>
            <Link to="/shop" className="hover:text-primary transition flex items-center">
              অফার
              <span className="bg-red-500 text-white text-[10px] px-1 rounded ml-1 tracking-wider font-bold">HOT</span>
            </Link>
          </nav>

          <div className="flex items-center gap-5 text-dark">
            <button className="hover:text-primary transition">
              <Search className="w-6 h-6" />
            </button>
            <button className="hover:text-primary transition">
              <User className="w-6 h-6" />
            </button>
            <button onClick={() => { setIsCartOpen(true); setIsMobileMenuOpen(false); }} className="relative hover:text-primary transition">
              <ShoppingCart className="w-6 h-6" />
              <span className="absolute -top-2 -right-2 bg-primary text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full font-bold">3</span>
            </button>
          </div>
        </div>

        {/* Mobile Menu Dropdown */}
        {isMobileMenuOpen && (
          <div className="md:hidden absolute top-full left-0 w-full bg-white border-b shadow-lg z-50">
            <nav className="flex flex-col font-heading font-medium text-dark">
              <Link to="/" className="px-4 py-3 border-b hover:bg-gray-50 hover:text-primary transition" onClick={() => setIsMobileMenuOpen(false)}>হোম</Link>
              <Link to="/shop" className="px-4 py-3 border-b hover:bg-gray-50 hover:text-primary transition" onClick={() => setIsMobileMenuOpen(false)}>শপ</Link>
              <Link to="/shop" className="px-4 py-3 border-b hover:bg-gray-50 hover:text-primary transition" onClick={() => setIsMobileMenuOpen(false)}>হেলমেট</Link>
              <Link to="/shop" className="px-4 py-3 border-b hover:bg-gray-50 hover:text-primary transition" onClick={() => setIsMobileMenuOpen(false)}>জ্যাকেট</Link>
              <Link to="/shop" className="px-4 py-3 hover:bg-gray-50 hover:text-primary transition flex items-center" onClick={() => setIsMobileMenuOpen(false)}>
                অফার
                <span className="bg-red-500 text-white text-[10px] px-1 rounded ml-2 tracking-wider font-bold">HOT</span>
              </Link>
            </nav>
          </div>
        )}
      </header>

      {/* Main Content */}
      <main className="flex-grow">
        <Outlet />
      </main>

      {/* Footer */}
      <footer className="bg-dark text-white pt-16 pb-8 mt-12 border-t-4 border-primary">
        <div className="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
          {/* Brand Info */}
          <div className="md:col-span-1">
            <h3 className="text-2xl font-display font-bold mb-4 tracking-tight uppercase text-white">MOTOGEAR</h3>
            <p className="text-gray-400 text-sm mb-6 leading-relaxed">
              বাংলাদেশের সবচেয়ে বড় প্রিমিয়াম রাইডিং গিয়ার শপ। অরিজিনাল প্রোডাক্টের গ্যারান্টি।
            </p>
            {/* Social Icons */}
            <div className="flex gap-4">
              <a href="#" className="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="Facebook">FB</a>
              <a href="#" className="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="Instagram">IG</a>
              <a href="#" className="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="YouTube">YT</a>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h4 className="font-bold font-heading text-lg mb-4 text-white uppercase">শপ (Shop)</h4>
            <ul className="flex flex-col gap-2 text-sm text-gray-400">
              <li><Link to="/shop" className="hover:text-primary transition">সব প্রোডাক্টস</Link></li>
              <li><Link to="/shop" className="hover:text-primary transition">হেলমেট</Link></li>
              <li><Link to="/shop" className="hover:text-primary transition">জ্যাকেট</Link></li>
              <li><Link to="/shop" className="hover:text-primary transition">গ্লাভস</Link></li>
            </ul>
          </div>

          {/* Support Links */}
          <div>
            <h4 className="font-bold font-heading text-lg mb-4 text-white uppercase">সাপোর্ট (Support)</h4>
            <ul className="flex flex-col gap-2 text-sm text-gray-400">
              <li><Link to="/" className="hover:text-primary transition">অর্ডার ট্র্যাকিং</Link></li>
              <li><Link to="/" className="hover:text-primary transition">রিটার্ন পলিসি</Link></li>
              <li><Link to="/" className="hover:text-primary transition">প্রাইভেসি পলিসি</Link></li>
              <li><Link to="/" className="hover:text-primary transition">আমাদের সম্পর্কে</Link></li>
            </ul>
          </div>

          {/* Contact Info */}
          <div>
            <h4 className="font-bold font-heading text-lg mb-4 text-white uppercase">যোগাযোগ (Contact)</h4>
            <ul className="flex flex-col gap-3 text-sm text-gray-400">
              <li className="flex items-start gap-2">
                <span className="text-primary mt-1">📞</span>
                <span><strong className="block text-white mb-1">ফোন:</strong> ০১৭XX-XXXXXX<br/>সকাল ১০টা - রাত ১০টা</span>
              </li>
              <li className="flex items-center gap-2">
                <span className="text-green-500">💬</span>
                <span>WhatsApp Support</span>
              </li>
              <li className="flex items-start gap-2">
                <span className="text-primary mt-1">📍</span>
                <span><strong className="block text-white mb-1">অফিস:</strong> ঢাকা, বাংলাদেশ</span>
              </li>
            </ul>
          </div>
        </div>

        {/* Security & Copyright */}
        <div className="container mx-auto px-4 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
          <p className="text-xs text-gray-500 text-center md:text-left">
            &copy; {new Date().getFullYear()} MotoGear. All rights reserved.
          </p>
          <div className="flex items-center gap-2">
            <span className="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">bKash</span>
            <span className="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">Nagad</span>
            <span className="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">Rocket</span>
            <span className="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">COD</span>
          </div>
        </div>
      </footer>
    </div>
  );
}
