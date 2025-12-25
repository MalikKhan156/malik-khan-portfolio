import React from 'react';
import Slider from 'react-slick';
import { Container, Row, Col, Button } from 'react-bootstrap';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';

function HeroSlider() {
  const settings = {
    dots: true,
    infinite: true,
    speed: 1000,
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 4000,
    fade: true,
    cssEase: "cubic-bezier(0.87, 0.03, 0.41, 0.9)"
  };

  const slides = [
    {
      id: 1,
      title: "Welcome to ShopEasy",
      subtitle: "Discover Amazing Products",
      description: "Shop from the comfort of your home with unbeatable prices and quality products.",
      image: "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80",
      buttonText: "Shop Now",
      buttonLink: "/products"
    },
    {
      id: 2,
      title: "Latest Electronics",
      subtitle: "Tech at Your Fingertips",
      description: "Explore cutting-edge technology with smartphones, laptops, and gadgets.",
      image: "https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80",
      buttonText: "Explore Tech",
      buttonLink: "/products"
    },
    {
      id: 3,
      title: "Fashion Forward",
      subtitle: "Style Meets Comfort",
      description: "Trendy clothing and accessories for every occasion and season.",
      image: "https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80",
      buttonText: "Shop Fashion",
      buttonLink: "/products"
    }
  ];

  return (
    <div className="hero-slider">
      <Slider {...settings}>
        {slides.map((slide, index) => (
          <div key={slide.id}>
            <div 
              className="hero-slide"
              style={{
                backgroundImage: `linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(${slide.image})`,
                backgroundSize: 'cover',
                backgroundPosition: 'center',
                height: '70vh',
                display: 'flex',
                alignItems: 'center'
              }}
            >
              <Container>
                <Row className="align-items-center h-100">
                  <Col lg={6}>
                    <motion.div
                      initial={{ opacity: 0, x: -100 }}
                      animate={{ opacity: 1, x: 0 }}
                      transition={{ duration: 0.8, delay: 0.2 }}
                    >
                      <h1 className="display-3 fw-bold text-white mb-3">
                        {slide.title}
                      </h1>
                      <h3 className="text-warning mb-4">
                        {slide.subtitle}
                      </h3>
                      <p className="lead text-white mb-4">
                        {slide.description}
                      </p>
                      <Button 
                        as={Link} 
                        to={slide.buttonLink}
                        className="btn-gradient"
                        size="lg"
                      >
                        {slide.buttonText}
                      </Button>
                    </motion.div>
                  </Col>
                </Row>
              </Container>
            </div>
          </div>
        ))}
      </Slider>
    </div>
  );
}

export default HeroSlider;