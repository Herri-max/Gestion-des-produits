# Product Management

A web app that helps a shop owner track the expiration dates of products. I built it to solve a real problem I saw in my father's store.

## The problem it solves

My father runs a store and had trouble keeping track of how many days were left before each product expired. Checking products by hand took time, and some products could expire without anyone noticing.

This app shows every product with its remaining days, and uses colors to show what needs attention first:

- **Yellow** row: less than 90 days left
- **Red** row: the product has expired

## Features

- Add a product with its image, expiration date and other details
- Display all products in a table
- Calculate the remaining days for each product
- Color the rows yellow or red depending on the remaining days
- [Edit and delete products, if you have it]

## Tech stack

- PHP
- MySQL
- HTML and CSS

## A technical challenge

The remaining days change every day, so they have to be updated in the database. Recalculating every row each time the page loads would be wasteful.

**Solution:** before displaying the products, the code checks for a cookie named `isUpdated`.
- If the cookie exists, the products are displayed right away.
- If it does not exist, all rows in the database are updated, then the cookie is set to last one day.

This way, the update runs once per day.

## Screenshots



## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL
2. Copy the project folder into `htdocs`
3. Open phpMyAdmin and create a database named `[database_name]`
4. Import the file `gestion_produits.sql`
5. Open `http://localhost/Gestion-des-produits`

## Future improvements

I plan to add AI features to make the app smarter. Planned ideas:

 - I want to integrate a computer vision AI system to track inventory in real-time via camera, automatically deducting taken items from the stock and triggering low-stock alerts.
 - alongside a product recommendation engine.

These features are planned and not implemented yet.

## What I learned

- Using PHP with MySQL
- Handling dates and cookies in PHP
- Building an app that answers a real need

## Author

Herri Mohamed, Digital Development student at CMC Marrakech-Safi
[GitHub](https://github.com/Herri-max) · [LinkedIn](https://www.linkedin.com/in/herri-mohamed-ab5530425)
