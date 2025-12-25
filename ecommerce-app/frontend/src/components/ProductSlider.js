import React from 'react';
import Slider from 'react-slick';
import { Card, Button } from 'react-bootstrap';
import { motion } from 'framer-motion';

function ProductSlider({ products, title }) {
  const settings = {
    dots: true,
    infinite: true,
    speed: 500,
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 1,
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
    ]
  };

  const handleAddToCart = (product) => {
    alert(`${product.name} added to cart!`);
  };

  return (
    <div className="product-slider-container my-5">
      <motion.h2 
        className="text-center mb-4"
        initial={{ opacity: 0, y: -50 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
      >
        {title}
      </motion.h2>
      
      <Slider {...settings}>
        {products.map((product, index) => (
          <div key={product.id} className="px-2">
            <motion.div
              initial={{ opacity: 0, y: 50 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.6, delay: index * 0.1 }}
            >
              <Card className="product-card h-100">
                <div className="position-relative overflow-hidden">
                  <Card.Img 
                    variant="top" 
                    src={product.image} 
                    className="product-image"
                  />
                  <div className="position-absolute top-0 end-0 m-2">
                    <span className="badge bg-success">New</span>
                  </div>
                </div>
                
                <Card.Body className="d-flex flex-column">
                  <Card.Title className="h6">{product.name}</Card.Title>
                  <Card.Text className="text-muted small">
                    {product.description}
                  </Card.Text>
                  
                  <div className="mt-auto">
                    <div className="d-flex justify-content-between align-items-center mb-3">
                      <h5 className="text-primary mb-0">
                        ₹{product.price.toLocaleString()}
                      </h5>
                      <small className="text-muted">
                        <span className="text-warning">★★★★☆</span>
                      </small>
                    </div>
                    
                    <Button 
                      variant="primary" 
                      className="w-100 btn-gradient"
                      onClick={() => handleAddToCart(product)}
                    >
                      Add to Cart
                    </Button>
                  </div>
                </Card.Body>
              </Card>
            </motion.div>
          </div>
        ))}
      </Slider>
    </div>
  );
}

export default ProductSlider;