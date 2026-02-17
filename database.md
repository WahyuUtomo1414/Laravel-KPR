# Tedja Property Selling Installments - Database Schema Documentation

## Table: users

Stores user data.

Columns: - id (int, PK) - name (string) - email (string) - password
(string) - photo (string) - phone (string)

Relationship: - users.id → mortgage_requests.user_id (1:N)

---

## Table: categories

House categories.

Columns: - id (int, PK) - name (string) - slug (string) - photo (string)

Relationship: - categories.id → houses.category_id (1:N)

---

## Table: cities

City data.

Columns: - id (int, PK) - name (string) - slug (string) - photo (string)

Relationship: - cities.id → houses.city_id (1:N)

---

## Table: houses

House data.

Columns: - id (int, PK) - name (string) - slug (string) - thumbnail
(string) - about (text) - price (int) - bedroom (int) - bathroom (int) -
certificate (string) - electric (int) - land_area (int) - building_area
(int) - category_id (int, FK) - city_id (int, FK)

Relationships: - houses.category_id → categories.id - houses.city_id →
cities.id - houses.id → house_photos.house_id - houses.id →
interests.house_id - houses.id → mortgage_requests.house_id

---

## Table: house_photos

Columns: - id (int, PK) - house_id (int, FK) - photo (string)

Relationship: - house_photos.house_id → houses.id

---

## Table: facilities

Columns: - id (int, PK) - name (string) - photo (string)

Relationship: - facilities.id → house_facilities.facility_id

---

## Table: house_facilities

Columns: - id (int, PK) - house_id (int, FK) - facility_id (int, FK)

Relationships: - house_facilities.house_id → houses.id -
house_facilities.facility_id → facilities.id

---

## Table: banks

Columns: - id (int, PK) - name (string) - photo (string)

Relationship: - banks.id → interests.bank_id

---

## Table: interests

Columns: - id (int, PK) - house_id (int, FK) - bank_id (int, FK) -
interest (int) - duration (int)

Relationships: - interests.house_id → houses.id - interests.bank_id →
banks.id

---

## Table: mortgage_requests

Columns: - id (int, PK) - user_id (int, FK) - house_id (int, FK) -
duration (int) - interest_id (int, FK) - house_price (int) - bank_name
(string) - interest (int) - dp_total_amount (int) - dp_percentage
(int) - loan_total_amount (int) - loan_interest_total_amount (int) -
monthly_amount (int) - status (string) - documents (string)

Relationships: - mortgage_requests.user_id → users.id -
mortgage_requests.house_id → houses.id - mortgage_requests.interest_id →
interests.id

---

## Table: installments

Columns: - id (int, PK) - mortgage_request_id (int, FK) - no_of_payment
(int) - total_tax_amount (int) - grand_total_amount (int) -
sub_total_amount (int) - insurance_amount (int) - proof (string) -
is_paid (boolean) - payment_type (string) - remaining_loan_amount (int)

Relationship: - installments.mortgage_request_id → mortgage_requests.id

---

## Relationship Summary

- User → Mortgage Request → Installments
- Category → Houses
- City → Houses
- House → Photos
- House → Interests → Bank
- House ↔ Facilities (Many-to-Many)
