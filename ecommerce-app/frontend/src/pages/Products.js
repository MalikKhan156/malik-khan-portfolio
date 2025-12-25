import React, { useState, useEffect } from 'react';
import { Container, Row, Col, Card, Button, Form } from 'react-bootstrap';
import { motion } from 'framer-motion';
import AnimatedDropdown from '../components/AnimatedDropdown';
import AOS from 'aos';

function Products() {
  useEffect(() => {
    AOS.init({ duration: 800 });
  }, []);

  // Enhanced products data with real images
  const [products] = useState([
    {
      id: 1,
      name: "iPhone 15 Pro Max",
      price: 159900,
      category: "Electronics",
      image: "https://images.unsplash.com/photo-1592750475338-74b7b21085ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Latest iPhone with titanium design and advanced camera system",
      rating: 4.8,
      inStock: true
    },
    {
      id: 2,
      name: "Samsung Galaxy S24 Ultra",
      price: 129999,
      category: "Electronics", 
      image: "https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "AI-powered flagship with S Pen and 200MP camera",
      rating: 4.7,
      inStock: true
    },
    {
      id: 3,
      name: "MacBook Pro M3",
      price: 199900,
      category: "Electronics",
      image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Professional laptop with M3 chip and Liquid Retina display",
      rating: 4.9,
      inStock: true
    },
    {
      id: 4,
      name: "Nike Air Jordan 1",
      price: 12995,
      category: "Fashion",
      image: "https://images.unsplash.com/photo-1556906781-9a412961c28c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Iconic basketball shoes with premium leather construction",
      rating: 4.6,
      inStock: true
    },
    {
      id: 5,
      name: "Adidas Ultraboost 22",
      price: 16999,
      category: "Fashion",
      image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Premium running shoes with Boost technology",
      rating: 4.5,
      inStock: false
    },
    {
      id: 6,
      name: "Sony WH-1000XM5",
      price: 29990,
      category: "Electronics",
      image: "https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Industry-leading noise canceling wireless headphones",
      rating: 4.8,
      inStock: true
    },
    {
      id: 7,
      name: "Levi's 501 Original Jeans",
      price: 4999,
      category: "Fashion",
      image: "https://images.unsplash.com/photo-1542272604-787c3835535d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Classic straight-fit jeans with authentic styling",
      rating: 4.4,
      inStock: true
    },
    {
      id: 8,
      name: "iPad Pro 12.9\"",
      price: 112900,
      category: "Electronics",
      image: "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80",
      description: "Powerful tablet with M2 chip and Liquid Retina display",
      rating: 4.7,
      inStock: true
    }
  ];

  const [selectedCategory, setSelectedCategory] = useState('All');
  const [searchTerm, setSearchTerm] = useState('');
  const [sortBy, setSortBy] = useState('name');

  // Filter and sort products
  const filteredProducts = products
    .filter(product => {
      const matchesCategory = selectedCategory === 'All' || product.category === selectedCategory;
      const matchesSearch = product.name.toLowerCase().includes(searchTerm.toLowerCase());
      return matchesCategory && matchesSearch;
    })
    .sort((a, b) => {
      switch(sortBy) {
        case 'price-low': return a.price - b.price;
        case 'price-high': return b.price - a.price;
        case 'rating': return b.rating - a.rating;
        default: return a.name.localeCompare(b.name);
      }
    });

  const categoryOptions = [
    { value: 'All', label: 'All Categories' },
    { value: 'Electronics', label: 'Electronics' },
    { value: 'Fashion', label: 'Fashion' }
  ];

  const sortOptions = [
    { value: 'name', label: 'Name (A-Z)' },
    { value: 'price-low', label: 'Price: Low to High' },
    { value: 'price-high', label: 'Price: High to Low' },
    { value: 'rating', label: 'Highest Rated' }
  ];

  const handleAddToCart = (product) => {
    if (!product.inStock) {
      alert('Sorry, this product is out of stock!');
      return;
    }
    alert(`${product.name} added to cart! 🛒`);
  };

  const renderStars = (rating) => {
    const stars = [];
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;

    for (let i = 0; i < fullStars; i++) {
      stars.push(<span key={i} className="text-warning">★</span>);
    }
    if (hasHalfStar) {
      stars.push(<span key="half" className="text-warning">☆</span>);
    }
    return stars;
  };

  return (
    <Container className="my-4">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6 }}
      >
        <h2 className="mb-4 text-center">
          <span className="bg-gradient text-primary">Our Products</span>
        </h2>
      </motion.div>
      
      {/* Enhanced Filters */}
      <motion.div
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.6, delay: 0.2 }}
      >
        <Row className="mb-4 g-3">
          <Col lg={4} md={6}>
            <div className="search-container">
              <Form.Control
                type="text"
                placeholder="🔍 Search products..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="search-input"
              />
            </div>
          </Col>
          <Col lg={4} md={6}>
            <AnimatedDropdown
              options={categoryOptions}
              selected={categoryOptions.find(opt => opt.value === selectedCategory)?.label}
              onSelect={setSelectedCategory}
              placeholder="Select Category"
            />
          </Col>
          <Col lg={4} md={6}>
            <AnimatedDropdown
              options={sortOptions}
              selected={sortOptions.find(opt => opt.value === sortBy)?.label}
              onSelect={setSortBy}
              placeholder="Sort By"
            />
          </Col>
        </Row>
      </motion.div>

      {/* Products Count */}
      <motion.div
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        transition={{ delay: 0.4 }}
        className="mb-3"
      >
        <p className="text-muted">
          Showing {filteredProducts.length} of {products.length} products
        </p>
      </motion.div>

      {/* Products Grid */}
      <Row>
        {filteredProducts.length > 0 ? (
          filteredProducts.map((product, index) => (
            <Col lg={4} md={6} key={product.id} className="mb-4">
              <motion.div
                initial={{ opacity: 0, y: 50 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.6, delay: index * 0.1 }}
                data-aos="fade-up"
                data-aos-delay={index * 100}
              >
                <Card className="product-card h-100">
                  <div className="position-relative overflow-hidden">
                    <Card.Img 
                      variant="top" 
                      src={product.image} 
                      className="product-image"
                    />
                    
                    {/* Badges */}
                    <div className="position-absolute top-0 end-0 m-2">
                      {!product.inStock && (
                        <span className="badge bg-danger mb-1 d-block">Out of Stock</span>
                      )}
                      {product.rating >= 4.5 && (
                        <span className="badge bg-warning">⭐ Top Rated</span>
                      )}
                    </div>

                    {/* Quick View Overlay */}
                    <div className="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0 hover-overlay">
                      <Button variant="light" size="sm">
                        Quick View
                      </Button>
                    </div>
                  </div>
                  
                  <Card.Body className="d-flex flex-column">
                    <Card.Title className="h6">{product.name}</Card.Title>
                    <Card.Text className="text-muted small flex-grow-1">
                      {product.description}
                    </Card.Text>
                    
                    {/* Rating */}
                    <div className="mb-2">
                      {renderStars(product.rating)}
                      <small className="text-muted ms-1">({product.rating})</small>
                    </div>
                    
                    <div className="mt-auto">
                      <div className="d-flex justify-content-between align-items-center mb-3">
                        <h5 className="text-primary mb-0">
                          ₹{product.price.toLocaleString()}
                        </h5>
                        <small className="text-success">
                          {product.inStock ? 'In Stock' : 'Out of Stock'}
                        </small>
                      </div>
                      
                      <Button 
                        variant={product.inStock ? "primary" : "secondary"}
                        className={`w-100 ${product.inStock ? 'btn-gradient' : ''}`}
                        onClick={() => handleAddToCart(product)}
                        disabled={!product.inStock}
                      >
                        {product.inStock ? 'Add to Cart' : 'Out of Stock'}
                      </Button>
                    </div>
                  </Card.Body>
                </Card>
              </motion.div>
            </Col>
          ))
        ) : (
          <Col>
            <motion.div
              initial={{ opacity: 0, scale: 0.8 }}
              animate={{ opacity: 1, scale: 1 }}
              className="text-center py-5"
            >
              <div className="mb-4">
                <span style={{ fontSize: '4rem' }}>🔍</span>
              </div>
              <h4>No products found</h4>
              <p className="text-muted">Try adjusting your search or filter criteria</p>
              <Button 
                variant="outline-primary"
                onClick={() => {
                  setSearchTerm('');
                  setSelectedCategory('All');
                }}
              >
                Clear Filters
              </Button>
            </motion.div>
          </Col>
        )}
      </Row>
    </Container>
  );
}

export default Products;