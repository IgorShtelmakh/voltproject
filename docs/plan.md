# CONTEXT

Create a small Laravel project in the root folder with base authentication for the User in the frontend, a Filament panel for the backoffice, a few models (see below), a database seeder for them and a single feature


# MODELS

Create base Laravel project with following models:

**User**
- id
- first_name
- last_name
- email
- password

**Admin**
- id
- email
- password

**Manufacturer**
- id
- title

**Distributor**
- id
- title

**Product**
- id
- manufacturer_id
- title
- ean
- picture_url


**Item**
- id
- product_id
- distributor_id
- price
- availability
- url

Create seeders for these models generating fake data.


# FRONTEND APP

App should be implemented by using Laravel Livewire

It should contain Sign Up / Sing In forms for non -authorized users.
If user authorized - he should see homepage 

Navigation items:
- Home - contains grid of top 10 products, top 5 distributors (by amount of products)
- Manufacturers - Grid containing list of all manufacturers. Picture, title, link "show products"
- Distributors - Grid containing list of all manufacturers. Picture, title, link "show offers"
- Products - just display grid of all prodicts (picture, title, price range). Filter by Manufacturer, Distributor
- Offers - just display grid of all prodicts offered (picture, title, price). Filter by Manufacturer, Distributor, price, availability (number of items)

When user clicks on some manufacturer - he should see list of products manufactured by it (see Products page filtered)
When user clicks on some distributor or product - he should see list of offers filtered by it.

Product page should contain all info about product + list of offers

# ADMIN AREA

Admnin area should manage all info from the database
Use Filament for it