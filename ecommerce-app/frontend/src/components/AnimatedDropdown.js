import React, { useState } from 'react';
import { Dropdown } from 'react-bootstrap';
import { motion, AnimatePresence } from 'framer-motion';
import { FaChevronDown } from 'react-icons/fa';

function AnimatedDropdown({ options, selected, onSelect, placeholder }) {
  const [isOpen, setIsOpen] = useState(false);

  const dropdownVariants = {
    hidden: {
      opacity: 0,
      y: -10,
      scale: 0.95
    },
    visible: {
      opacity: 1,
      y: 0,
      scale: 1,
      transition: {
        duration: 0.2,
        ease: "easeOut"
      }
    },
    exit: {
      opacity: 0,
      y: -10,
      scale: 0.95,
      transition: {
        duration: 0.15
      }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, x: -20 },
    visible: (i) => ({
      opacity: 1,
      x: 0,
      transition: {
        delay: i * 0.05,
        duration: 0.2
      }
    })
  };

  return (
    <div className="animated-dropdown position-relative">
      <motion.button
        className="btn btn-outline-primary w-100 d-flex justify-content-between align-items-center custom-dropdown"
        onClick={() => setIsOpen(!isOpen)}
        whileHover={{ scale: 1.02 }}
        whileTap={{ scale: 0.98 }}
      >
        <span>{selected || placeholder}</span>
        <motion.div
          animate={{ rotate: isOpen ? 180 : 0 }}
          transition={{ duration: 0.2 }}
        >
          <FaChevronDown />
        </motion.div>
      </motion.button>

      <AnimatePresence>
        {isOpen && (
          <motion.div
            className="position-absolute w-100 mt-2 bg-white border rounded-3 shadow-lg"
            style={{ zIndex: 1000 }}
            variants={dropdownVariants}
            initial="hidden"
            animate="visible"
            exit="exit"
          >
            <div className="py-2">
              {options.map((option, index) => (
                <motion.div
                  key={option.value}
                  className="px-3 py-2 cursor-pointer hover-bg-light"
                  variants={itemVariants}
                  initial="hidden"
                  animate="visible"
                  custom={index}
                  onClick={() => {
                    onSelect(option.value);
                    setIsOpen(false);
                  }}
                  whileHover={{ 
                    backgroundColor: "#f8f9fa",
                    x: 5,
                    transition: { duration: 0.1 }
                  }}
                  style={{ cursor: 'pointer' }}
                >
                  {option.label}
                </motion.div>
              ))}
            </div>
          </motion.div>
        )}
      </AnimatePresence>

      {/* Backdrop to close dropdown */}
      {isOpen && (
        <div
          className="position-fixed top-0 start-0 w-100 h-100"
          style={{ zIndex: 999 }}
          onClick={() => setIsOpen(false)}
        />
      )}
    </div>
  );
}

export default AnimatedDropdown;