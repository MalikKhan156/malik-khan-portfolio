import React from 'react';
import { Container, Row, Col } from 'react-bootstrap';

function Footer() {
  return (
    <footer className="footer">
      <Container>
        <Row>
          <Col md={4}>
            <h5>ShopEasy</h5>
            <p>Your one-stop destination for all shopping needs.</p>
          </Col>
          <Col md={4}>
            <h5>Quick Links</h5>
            <ul className="list-unstyled">
              <li><a href="/" className="text-light">Home</a></li>
              <li><a href="/products" className="text-light">Products</a></li>
              <li><a href="/cart" className="text-light">Cart</a></li>
            </ul>
          </Col>
          <Col md={4}>
            <h5>Contact Info</h5>
            <p>Email: info@shopeasy.com</p>
            <p>Phone: +91 12345 67890</p>
          </Col>
        </Row>
        <hr className="text-light" />
        <Row>
          <Col className="text-center">
            <p>&copy; 2025 ShopEasy. All rights reserved.</p>
          </Col>
        </Row>
      </Container>
    </footer>
  );
}

export default Footer;