# E-Commerce API Documentation

**Base URL:** `http://127.0.0.1:8000/api`

**Authentication:** Bearer Token (Laravel Sanctum)

## Admin Credentials
- **Email:** admin@shop.com
- **Password:** admin123

## Test User Credentials
- **Email:** test@example.com
- **Password:** password

---

## Public Endpoints (No Authentication Required)

### 1. Get All Categories
```http
GET /api/categories
```

**Response:**
```json
{
  "success": true,
  "message": "Categories fetched successfully",
  "data": [
    {
      "id": 1,
      "name": "Electronics",
      "slug": "electronics",
      "description": "Electronic devices and gadgets"
    }
  ]
}
```

---

### 2. Get All Products
```http
GET /api/products
```

**Query Parameters (Optional):**
- `category_id` - Filter by category ID
- `min_price` - Minimum price filter
- `max_price` - Maximum price filter
- `page` - Page number for pagination

**Example:**
```http
GET /api/products?category_id=4&min_price=50&max_price=100&page=1
```

**Response:**
```json
{
  "success": true,
  "message": "Products fetched successfully",
  "data": [
    {
      "id": 4,
      "name": "Wireless Bluetooth Headphones",
      "slug": "wireless-bluetooth-headphones",
      "description": "High-quality wireless headphones...",
      "price": "79.99",
      "stock": 50,
      "image": "http://127.0.0.1:8000/storage/products/headphones.jpg",
      "category": {
        "id": 4,
        "name": "Electronics"
      },
      "rating_avg": null,
      "reviews_count": 0,
      "created_at": "28 Jun 2026"
    }
  ],
  "pagination": {
    "total": 16,
    "per_page": 12,
    "current_page": 1,
    "last_page": 2
  }
}
```

---

### 3. Get Product Details
```http
GET /api/products/{id}
```

**Response:**
```json
{
  "success": true,
  "message": "Product fetched successfully",
  "data": {
    "id": 4,
    "name": "Wireless Bluetooth Headphones",
    "slug": "wireless-bluetooth-headphones",
    "description": "High-quality wireless headphones...",
    "price": "79.99",
    "stock": 50,
    "image": "http://127.0.0.1:8000/storage/products/headphones.jpg",
    "category": {
      "id": 4,
      "name": "Electronics"
    },
    "rating_avg": null,
    "reviews_count": 0,
    "created_at": "28 Jun 2026"
  }
}
```

---

### 4. Search Products
```http
GET /api/products/search?q={keyword}
```

**Example:**
```http
GET /api/products/search?q=wireless
```

**Response:**
```json
{
  "success": true,
  "message": "Search results for: wireless",
  "data": [...]
}
```

---

### 5. Get Product Reviews
```http
GET /api/products/{id}/reviews
```

**Response:**
```json
{
  "success": true,
  "message": "Reviews fetched successfully",
  "data": [
    {
      "id": 1,
      "user_id": 2,
      "product_id": 4,
      "rating": 5,
      "comment": "Great product!",
      "created_at": "28 Jun 2026",
      "user": {
        "id": 2,
        "name": "Test User"
      }
    }
  ]
}
```

---

## Authentication Endpoints

### 6. Register
```http
POST /api/register
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "user": {
      "id": 3,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

---

### 7. Login
```http
POST /api/login
```

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 3,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
  }
}
```

---

## Protected Endpoints (Require Authentication)

**Headers:**
```
Authorization: Bearer {token}
```

---

### 8. Logout
```http
POST /api/logout
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully",
  "data": null
}
```

---

### 9. Get User Profile
```http
GET /api/profile
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Profile fetched successfully",
  "data": {
    "id": 2,
    "name": "Test User",
    "email": "test@example.com",
    "is_admin": false,
    "created_at": "28 Jun 2026"
  }
}
```

---

### 10. Update Profile
```http
PUT /api/profile
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Updated Name",
  "email": "updated@example.com"
}
```

---

### 11. Change Password
```http
PUT /api/profile/password
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "current_password": "oldpassword",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

---

### 12. Get Wishlist
```http
GET /api/wishlist
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Wishlist fetched successfully",
  "data": [
    {
      "id": 1,
      "user_id": 2,
      "product_id": 4,
      "product": {
        "id": 4,
        "name": "Wireless Bluetooth Headphones",
        "price": "79.99",
        "image": "http://127.0.0.1:8000/storage/products/headphones.jpg"
      }
    }
  ]
}
```

---

### 13. Add to Wishlist
```http
POST /api/wishlist/{productId}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Added to wishlist",
  "data": null
}
```

---

### 14. Remove from Wishlist
```http
DELETE /api/wishlist/{productId}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Removed from wishlist",
  "data": null
}
```

---

### 15. Get Cart
```http
GET /api/cart
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Cart fetched",
  "data": {
    "items": [
      {
        "id": 1,
        "quantity": 2,
        "subtotal": 159.98,
        "product": {
          "id": 4,
          "name": "Wireless Bluetooth Headphones",
          "price": "79.99",
          "stock": 50,
          "image": "http://127.0.0.1:8000/storage/products/headphones.jpg"
        }
      }
    ],
    "total": 159.98
  }
}
```

---

### 16. Add to Cart
```http
POST /api/cart/{productId}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "quantity": 2
}
```

**Response:**
```json
{
  "success": true,
  "message": "Added to cart",
  "data": null
}
```

---

### 17. Update Cart Item
```http
PUT /api/cart/{productId}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "quantity": 3
}
```

**Response:**
```json
{
  "success": true,
  "message": "Cart updated",
  "data": null
}
```

---

### 18. Remove from Cart
```http
DELETE /api/cart/{productId}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Item removed from cart",
  "data": null
}
```

---

### 19. Get Orders
```http
GET /api/orders
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Orders fetched",
  "data": [
    {
      "id": 1,
      "total_price": "159.98",
      "status": "pending",
      "address": "123 Main St",
      "created_at": "28 Jun 2026, 3:00 PM",
      "items": [
        {
          "id": 1,
          "product_id": 4,
          "quantity": 2,
          "price": "79.99",
          "product": {
            "id": 4,
            "name": "Wireless Bluetooth Headphones",
            "image": "http://127.0.0.1:8000/storage/products/headphones.jpg"
          }
        }
      ]
    }
  ]
}
```

---

### 20. Get Order Details
```http
GET /api/orders/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Order fetched",
  "data": {
    "id": 1,
    "total_price": "159.98",
    "status": "pending",
    "address": "123 Main St",
    "created_at": "28 Jun 2026, 3:00 PM",
    "items": [...]
  }
}
```

---

### 21. Checkout
```http
POST /api/checkout
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "address": "123 Main St, City, Country"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Order placed successfully",
  "data": {
    "id": 1,
    "total_price": "159.98",
    "status": "pending",
    "address": "123 Main St, City, Country",
    "created_at": "28 Jun 2026, 3:00 PM",
    "items": [...]
  }
}
```

---

### 22. Add Product Review
```http
POST /api/products/{productId}/reviews
```

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "rating": 5,
  "comment": "Great product! Highly recommended."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Review added successfully",
  "data": {
    "id": 1,
    "user_id": 2,
    "product_id": 4,
    "rating": 5,
    "comment": "Great product! Highly recommended.",
    "created_at": "28 Jun 2026"
  }
}
```

---

## Error Responses

All endpoints return error responses in this format:

```json
{
  "success": false,
  "message": "Error message",
  "data": null
}
```

**Common HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `401` - Unauthorized (missing or invalid token)
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

## Vue.js Integration Notes

### Axios Configuration
```javascript
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Content-Type': 'application/json',
  },
});

// Add token to requests
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

### Authentication Flow
1. **Register/Login:** Store the token in `localStorage`
2. **Protected Routes:** Include `Authorization: Bearer {token}` header
3. **Logout:** Remove token from `localStorage`

### Image URLs
Product images are served from:
```
http://127.0.0.1:8000/storage/products/{filename}
```

### CORS Configuration
The Laravel API is configured to accept requests from any origin (`Access-Control-Allow-Origin: *`), so your Vue.js app can connect without CORS issues.

---

## Admin Panel Routes

The admin panel is built with Laravel Blade and accessible at:

- **Admin Login:** `http://127.0.0.1:8000/admin/login`
- **Dashboard:** `http://127.0.0.1:8000/admin/dashboard`
- **Categories:** `http://127.0.0.1:8000/admin/categories`
- **Products:** `http://127.0.0.1:8000/admin/products`
- **Orders:** `http://127.0.0.1:8000/admin/orders`
- **Users:** `http://127.0.0.1:8000/admin/users`

---

## Testing with Postman

1. Import the API endpoints into Postman
2. For protected endpoints, add the token in the Authorization header:
   - Key: `Authorization`
   - Value: `Bearer {your_token}`
3. Test public endpoints without authentication
4. Test protected endpoints after login to get the token

---

## Database Information

**Database Name:** `ecommerce_db`
**Tables:**
- `users` - User accounts (admin and customers)
- `categories` - Product categories
- `products` - Product listings
- `wishlists` - User wishlist items
- `carts` - Shopping cart items
- `orders` - Customer orders
- `order_items` - Items in each order
- `reviews` - Product reviews
- `personal_access_tokens` - Sanctum authentication tokens

---

## Next Steps for Vue.js Development

1. Create a new Vue.js project (Vue 3 + Vite)
2. Install Axios for API calls
3. Install Vue Router for navigation
4. Install Pinia for state management
5. Configure Axios base URL to `http://127.0.0.1:8000/api`
6. Implement authentication flow (register/login/logout)
7. Create pages for products, cart, wishlist, orders, profile
8. Implement route guards for protected pages
9. Test all features with the Laravel API

---

**Server Status:** Laravel development server running on `http://127.0.0.1:8000`

**Last Updated:** June 28, 2026
