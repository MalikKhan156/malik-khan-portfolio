import React, { useEffect } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { motion } from 'framer-motion';
import HeroSlider from '../components/HeroSlider';
import ProductSlider from '../components/ProductSlider';
import AOS from 'aos';
import 'aos/dist/aos.css';

function Home() {
  useEffect(() => {
    AOS.init({
      duration: 1000,
      once: true
    });
  }, []);

  const featuredProducts = [
    {
      id: 1,
      name: "iPhone 15 Pro",
      price: 134900,
      image: "https://images.unsplash.com/photo-1592750475338-74b7b21085ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Latest iPhone with titanium design and A17 Pro chip"
    },
    {
      id: 2,
      name: "MacBook Pro M3",
      price: 199900,
      image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Powerful laptop with M3 chip for professionals"
    },
    {
      id: 3,
      name: "AirPods Pro",
      price: 24900,
      image: "https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Wireless earbuds with active noise cancellation"
    },
    {
      id: 4,
      name: "iPad Air",
      price: 59900,
      image: "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Versatile tablet for work and creativity"
    },
    {
      id: 5,
      name: "Apple Watch",
      price: 41900,
      image: "https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Advanced health and fitness tracking"
    }
  ];

  const trendingProducts = [
    {
      id: 6,
      name: "Samsung Galaxy S24",
      price: 79999,
      image: "https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "AI-powered Android flagship smartphone"
    },
    {
      id: 7,
      name: "Sony WH-1000XM5",
      price: 29990,
      image: "https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Industry-leading noise canceling headphones"
    },
    {
      id: 8,
      name: "Nintendo Switch",
      price: 29999,
      image: "https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Hybrid gaming console for home and portable play"
    },
    {
      id: 9,
      name: "Dell XPS 13",
      price: 89999,
      image: "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Ultra-portable laptop with stunning display"
    }
  ];

  return (
    <div>
      {/* Hero Slider */}
      <HeroSlider />

      {/* Featured Products Slider */}
      <Container>
        <ProductSlider products={featuredProducts} title="🔥 Featured Products" />
      </Container>

      {/* Features Section */}
      <section className="py-5 animated-bg">
        <Container>
          <motion.div
            initial={{ opacity: 0, y: 50 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8 }}
          >
            <h2 className="text-center text-white mb-5">Why Choose ShopEasy?</h2>
          </motion.div>
          
          <Row className="g-4">
            <Col md={4} data-aos="fade-up" data-aos-delay="100">
              <div className="feature-card">
                <div className="feature-icon">🚚</div>
                <h4>Free Delivery</h4>
                <p>Free delivery on orders above ₹500. Fast and reliable shipping nationwide.</p>
              </div>
            </Col>
            <Col md={4} data-aos="fade-up" data-aos-delay="200">
              <div className="feature-card">
                <div className="feature-icon">🔒</div>
                <h4>Secure Payment</h4>
                <p>100% secure payment gateway with multiple payment options for your convenience.</p>
              </div>
            </Col>
            <Col md={4} data-aos="fade-up" data-aos-delay="300">
              <div className="feature-card">
                <div className="feature-icon">↩️</div>
                <h4>Easy Returns</h4>
                <p>7-day hassle-free return policy. No questions asked, full refund guaranteed.</p>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Trending Products */}
      <Container>
        <ProductSlider products={trendingProducts} title="📈 Trending Now" />
      </Container>

      {/* Newsletter Section */}
      <section className="py-5" style={{ background: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)' }}>
        <Container>
          <Row className="justify-content-center text-center">
            <Col lg={6} data-aos="zoom-in">
              <motion.div
                initial={{ scale: 0.8, opacity: 0 }}
                animate={{ scale: 1, opacity: 1 }}
                transition={{ duration: 0.6 }}
                className="text-white"
              >
                <h3 className="mb-4">Stay Updated!</h3>
                <p className="mb-4">Subscribe to our newsletter for exclusive deals and latest product updates.</p>
                <div className="d-flex gap-2 justify-content-center">
                  <input 
                    type="email" 
                    className="form-control search-input" 
                    placeholder="Enter your email"
                    style={{ maxWidth: '300px' }}
                  />
                  <button className="btn btn-gradient">Subscribe</button>
                </div>
              </motion.div>
            </Col>
          </Row>
        </Container>
      </section>
    </div>
  );
}

export default Home;