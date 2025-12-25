import React, { useState } from 'react';
import { Container, Row, Col, Card, Button, Table, Badge } from 'react-bootstrap';
import { motion, AnimatePresence } from 'framer-motion';
import { FaTrash, FaPlus, FaMinus, FaShoppingBag } from 'react-icons/fa';

function Cart() {
  const [cartItems, setCartItems] = useState([
    {
      id: 1,
      name: "iPhone 15 Pro",
      price: 134900,
      quantity: 1,
      image: "https://images.unsplash.com/photo-1592750475338-74b7b21085ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80"
    },
    {
      id: 2,
      name: "MacBook Pro M3",
      price: 199900,
      quantity: 1,
      image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80"
    }
  ]);

  const updateQuantity = (id, newQuantity) => {
    if (newQuantity === 0) {
      removeItem(id);
      return;
    }
    setCartItems(items =>
      items.map(item =>
        item.id === id ? { ...item, quantity: newQuantity } : item
      )
    );
  };

  const removeItem = (id) => {
    setCartItems(items => items.filter(item => item.id !== id));
  };

  const getTotalPrice = () => {
    return cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
  };

  const getTotalItems = () => {
    return cartItems.reduce((total, item) => total + item.quantity, 0);
  };

  if (cartItems.length === 0) {
    return (
      <Container className="my-5">
        <motion.div
          initial={{ opacity: 0, y: 50 }}
          animate={{ opacity: 1, y: 0 }}
          className="text-center py-5"
        >
          <div className="mb-4">
            <FaShoppingBag size={80} className="text-muted" />
          </div>
          <h3>Your cart is empty</h3>
          <p className="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
          <Button href="/products" className="btn-gradient">
            Continue Shopping
          </Button>
        </motion.div>
      </Container>
    );
  }

  return (
    <Container className="my-4">
      <motion.div
        initial={{ opacity: 0, y: -20 }}
        animate={{ opacity: 1, y: 0 }}
      >
        <Row className="align-items-center mb-4">
          <Col>
            <h2>Shopping Cart</h2>
            <p className="text-muted">
              {getTotalItems()} {getTotalItems() === 1 ? 'item' : 'items'} in your cart
            </p>
          </Col>
          <Col xs="auto">
            <Badge bg="primary" className="fs-6">
              ₹{getTotalPrice().toLocaleString()}
            </Badge>
          </Col>
        </Row>
      </motion.div>

      <Row>
        <Col lg={8}>
          <Card className="shadow-sm">
            <Card.Body className="p-0">
              <AnimatePresence>
                {cartItems.map((item, index) => (
                  <motion.div
                    key={item.id}
                    initial={{ opacity: 0, x: -50 }}
                    animate={{ opacity: 1, x: 0 }}
                    exit={{ opacity: 0, x: 50 }}
                    transition={{ duration: 0.3, delay: index * 0.1 }}
                    className={`p-4 ${index !== cartItems.length - 1 ? 'border-bottom' : ''}`}
                  >
                    <Row className="align-items-center">
                      <Col md={2}>
                        <img
                          src={item.image}
                          alt={item.name}
                          className="img-fluid rounded"
                          style={{ maxHeight: '80px', objectFit: 'cover' }}
                        />
                      </Col>
                      
                      <Col md={4}>
                        <h6 className="mb-1">{item.name}</h6>
                        <p className="text-muted small mb-0">
                          ₹{item.price.toLocaleString()} each
                        </p>
                      </Col>
                      
                      <Col md={3}>
                        <div className="d-flex align-items-center justify-content-center">
                          <Button
                            variant="outline-secondary"
                            size="sm"
                            onClick={() => updateQuantity(item.id, item.quantity - 1)}
                            className="rounded-circle p-1"
                            style={{ width: '32px', height: '32px' }}
                          >
                            <FaMinus size={12} />
                          </Button>
                          
                          <span className="mx-3 fw-bold">{item.quantity}</span>
                          
                          <Button
                            variant="outline-secondary"
                            size="sm"
                            onClick={() => updateQuantity(item.id, item.quantity + 1)}
                            className="rounded-circle p-1"
                            style={{ width: '32px', height: '32px' }}
                          >
                            <FaPlus size={12} />
                          </Button>
                        </div>
                      </Col>
                      
                      <Col md={2}>
                        <h6 className="text-primary mb-0">
                          ₹{(item.price * item.quantity).toLocaleString()}
                        </h6>
                      </Col>
                      
                      <Col md={1}>
                        <Button
                          variant="outline-danger"
                          size="sm"
                          onClick={() => removeItem(item.id)}
                          className="rounded-circle p-1"
                          style={{ width: '32px', height: '32px' }}
                        >
                          <FaTrash size={12} />
                        </Button>
                      </Col>
                    </Row>
                  </motion.div>
                ))}
              </AnimatePresence>
            </Card.Body>
          </Card>
        </Col>

        <Col lg={4}>
          <motion.div
            initial={{ opacity: 0, x: 50 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: 0.3 }}
          >
            <Card className="shadow-sm sticky-top" style={{ top: '100px' }}>
              <Card.Header className="bg-primary text-white">
                <h5 className="mb-0">Order Summary</h5>
              </Card.Header>
              <Card.Body>
                <div className="d-flex justify-content-between mb-2">
                  <span>Subtotal ({getTotalItems()} items)</span>
                  <span>₹{getTotalPrice().toLocaleString()}</span>
                </div>
                
                <div className="d-flex justify-content-between mb-2">
                  <span>Shipping</span>
                  <span className="text-success">Free</span>
                </div>
                
                <div className="d-flex justify-content-between mb-2">
                  <span>Tax</span>
                  <span>₹{Math.round(getTotalPrice() * 0.18).toLocaleString()}</span>
                </div>
                
                <hr />
                
                <div className="d-flex justify-content-between mb-3">
                  <strong>Total</strong>
                  <strong className="text-primary">
                    ₹{Math.round(getTotalPrice() * 1.18).toLocaleString()}
                  </strong>
                </div>
                
                <Button className="w-100 btn-gradient mb-2" size="lg">
                  Proceed to Checkout
                </Button>
                
                <Button variant="outline-primary" className="w-100" href="/products">
                  Continue Shopping
                </Button>
              </Card.Body>
            </Card>
          </motion.div>
        </Col>
      </Row>
    </Container>
  );
}

export default Cart;