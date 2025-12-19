# Demo_PromotionalMessage module

A module that allows an admin to define and display custom promotional messages on the product detail pages (PDP) 
* display default msg if special promo msg is not set on product or if attribute is not set on configuration
* display promo msg from product attribute special promo
* by default enabled and attribute `special_promo` and `default_message` is configured 

## Installation details

* Add repo

```bash
composer config repositories.demo-promo-msg vcs https://github.com/4j4yk/Demo_PromotionalMessage.git
```

install module

```bash
composer require demo/module-promotional-message dev-main
php bin/magento module:enable Demo_PromotionalMessage
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
php bin/magento cache:flush
```

## Extensibility

Extension developers can interact with the `Demo_PromotionalMessage` module and extend the functionality.

### Frontend

The module utilizes the layout handle [catalog_product_view.xml](view/frontend/layout/catalog_product_view.xml) and [frontend](view/frontend) to add [promotional-message.phtml](view/frontend/templates/promotional-message.phtml) to the PDP page.

### Database

The module uses [ProductAttributeSpecialPromo.php](Setup/Patch/Data/ProductAttributeSpecialPromo.php) patch to create `special_promo` product attribute if it doesn't exist at the time of installation.

## Additional information

The patch is applied once. If you wonder why it's not working, two reasons -
* patch_list already has an entry
* attribute already exists

# Screenshots/Demo

![demo](demo.gif)




