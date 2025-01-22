<?php

namespace app\tiers\website\controllers;

use app\components\inherits\web\Controller;
use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Booking;
use app\models\Category;
use app\models\CategoryLocal;
use app\models\Content;
use app\models\ContentCategory;
use app\models\Setting;
use app\models\TypeList;
use FFI\Exception as FFIException;
use Yii;
use yii\db\Exception;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

class DefaultController extends Controller
{

    public function beforeAction($action)
    {
        if (in_array($action->id, ['login', 'logout'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $listingTypesRef = Setting::reference("cms.categories.listings.listing-types");
        $propertyTypesRef = Setting::reference("cms.categories.listings.property-types");
        $countriesRef = Setting::reference("cms.categories.listings.countries");

        $listingTypes = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($listingTypesRef->value)?->children ?? []);
        $propertyTypes = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($propertyTypesRef->value)?->children ?? []);

        $countries = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($countriesRef->value)?->children ?? []);
        return $this->render("home.twig", [
            'listingTypes' => $listingTypes,
            'countries' => $countries,
            'propertyTypes' => $propertyTypes
        ]);
    }

    public function actionLogin()
    {

        if (isAuth()) {
            $urlstr = Yii::$app->user->returnUrl;
            if (strpos($urlstr, 'changepassword') !== false) {
                return $this->redirect(['/default/index']);
            } else if (strpos($urlstr, 'signup') !== false) {
                return $this->redirect(['/default/index']);
            } else if (strpos($urlstr, 'Login') !== false) {
                return $this->redirect(['/default/index']);
            } else {
                return $this->redirect(Yii::$app->user->returnUrl ?: Yii::$app->homeUrl);
            }

        }

        if (isPost()) {
            $redirectUrl = login(['/default/index']);
            if ($redirectUrl) {
                return $this->redirect($redirectUrl);
            }
            flash("error", "Login Failed!");
            return $this->redirect(['/default/login']);
        }
        Yii::$app->user->setReturnUrl(Yii::$app->request->referrer);
        return $this->render('login.twig');
    }

    public function actionProfile()
    {
        if (!isAuth()) {
            return $this->redirect(['/default/index']);
        }
        $clientID = identity()->id;
        $bookings = Booking::find()->joinWith('property property')->where(['client_id' => $clientID])->orderBy(['day' => SORT_DESC, 'from' => SORT_DESC])->all();
        $bookingsArr = [];
        foreach ($bookings as $booking) {
            $bookingsArr[] = [
                'id' => $booking->id,
                'client_id' => $booking->client_id,
                'property_id' => $booking->property_id,
                'day' => $booking->day,
                'from' => $booking->from,
                'to' => $booking->to,
                'status' => $booking->status,
                'type' => $booking->type,
                'propertyUrl' => $booking->property->url
            ];
        }


        $wishlist = getWishlist($clientID);
        $items = $wishlist->items;
        $contents = [];
        foreach ($items as $item) {
            $contents[] = $item->content;
        }

        $user = identity();
        return $this->render('profile.twig', ['client' => $user->client, 'username' => $user->username, 'wishlistItemsModels' => $contents, 'bookings' => $bookingsArr]);
    }

    public function actionWishlist()
    {
        if (!isAuth()) {
            return $this->redirect(['/default/index']);
        }

        $wishlist = getWishlist(identity()->id);
        $items = $wishlist->items;
        $contents = [];
        foreach ($items as $item) {
            $contents[] = $item->content;
        }

        return $this->render("wishlist.twig", ['wishlistItemsModels' => $contents]);
    }

    public function actionLogout()
    {
        logout();
        return $this->redirect(['/default/index']);
    }

    public function actionSignup()
    {
        return $this->render("signup.twig");
    }

    public function actionCompare($idFirst, $idSecond)
    {
        $listingFirst = Content::findOne($idFirst);
        $listingSecond = Content::findOne($idSecond);
        return $this->render("compare.twig", ['listingFirst' => $listingFirst, 'listingSecond' => $listingSecond]);
    }

    public function actionListWithUs()
    {
        return $this->render("list-with-us.twig");
    }

    public function actionBlogs()
    {
        return $this->render("blogs.twig");
    }

    public function actionListings(string $type)
    {
        if ($type == 'Buy') {
            $listingsType = CategoryLocal::find()->joinWith('category')->where(['title' => 'SELL', 'language' => language(), 'category.status' => CategoryStatus::ACTIVE->value])->one();
        } elseif ($type == 'Rent') {
            $listingsType = CategoryLocal::find()->joinWith('category')->where(['title' => 'RENT', 'language' => language(), 'category.status' => CategoryStatus::ACTIVE->value])->one();
        }
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT MAX(updated_at) FROM content
            INNER JOIN content_category ON content_category.content_id = content.id
            WHERE content.type = "listings"
            AND content_category.category_id = :listingsType',
            'params' => [':listingsType' => $listingsType->category_id],
        ]);

        $query = Content::find()
            ->innerJoin('content_local', 'content.id = content_local.content_id')
            ->where([
                'content.type' => 'listings',
                'content_local.language' => language(),
                'content.status' => ContentStatus::ACTIVE->value
            ]);

        $query->innerJoin('content_category listingTypeCat', 'content.id = listingTypeCat.content_id');
        $query->andWhere(['listingTypeCat.category_id' => $listingsType->category_id]);
        // Exclude Offplans
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value)->id ?? 0;

        if ($offplan) {
            $query->andWhere([
                'not in', 'content.id',
                ContentCategory::find()
                    ->select('content_id')
                    ->where(['category_id' => $offplan])
            ]);
        }
        $query->orderBy(['content.position' => SORT_ASC, 'content.updated_at' => SORT_DESC]);
        $query->groupBy('content.id');
        $listingsCount = $query->count();
        $isThereMore = ($listingsCount - 8) > 0  ? true : false;
        $listings = $query->limit(8)->cache(true, $dependency)->all();


        $countriesRef = Setting::reference("cms.categories.listings.countries");
        $propertyTypesRef = Setting::reference("cms.categories.listings.property-types");
        $listingTypesRef = Setting::reference("cms.categories.listings.listing-types");
        $countries = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($countriesRef->value)->children);
        $propertyTypes = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($propertyTypesRef->value)->children);
        $listingTypes = array_map(function ($child) {
            return [
                'value' => $child->id,
                'label' => $child->local->title,
            ];
        }, Category::findOne($listingTypesRef->value)->children);

        $residentials = TypeList::find()->where(['type' => 'residentials', 'status' => 'accepted'])->all();

        // foreach ($residentials as $residential){
        //     print_r($residential->label);
        //     echo '<br>';
        // }
        // exit;
        $commertials = TypeList::find()->where(['type' => 'commercials', 'status' => 'accepted'])->all();


        return $this->render("listings.twig", [
            'listings' => $listings,
            'listingsCount' => $listingsCount,
            'isThereMore' => $isThereMore,
            'countries' => $countries,
            'propertyTypes' => $propertyTypes,
            'listingTypes' => $listingTypes,
            'activeCategory' => $listingsType,
            'residentials' => $residentials,
            'commertials' => $commertials
        ]);
    }

    public function actionOffPlan()
    {
        $offplanRef = Setting::reference("cms.categories.listings.off-plans");
        $offplan = Category::findOne($offplanRef->value);

        $dependency = new \yii\caching\DbDependency([
            'sql' => 'SELECT MAX(content.updated_at) FROM `content` INNER JOIN `content_category` ON content_category.content_id = content.id
            WHERE `content.type` = "listings" AND `content_category.category_id` = :offplan',
            'params' => [':offplan' => $offplan->id],
        ]);

        $offPlans = Content::find()
            ->joinWith(['contentCategories contentCategories'])
            ->where(['contentCategories.category_id' => $offplan->id, 'status' => ContentStatus::ACTIVE->value])
            ->cache(true, $dependency)
            ->all();



        return $this->render("offplans.twig", ['offplans' => $offPlans]);
    }

    public function actionAbout()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.about"',
        ]);

        $default = Content::find()->where(['type' => 'default.about', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("about.twig", ['default' => $default]);
    }

    public function actionContact()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.contact"',
        ]);

        $default = Content::find()->where(['type' => 'default.contact', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("contact.twig", ['default' => $default]);
    }

    public function actionOurTeam()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.team"',
        ]);

        $default = Content::find()->where(['type' => 'default.team', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("team.twig", ['default' => $default]);
    }

    public function actionCareers()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.career"',
        ]);

        $default = Content::find()->where(['type' => 'default.career', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();
        $currentUrl = Url::to('', true);

        return $this->render("careers.twig", ['default' => $default, 'currentUrl' => $currentUrl]);
    }

    public function actionPropertyManagement()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.management"',
        ]);

        $default = Content::find()->where(['type' => 'default.management', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("property-management.twig", ['default' => $default]);
    }


    public function actionMortageCalculator()
    {
        if (isset($_GET['price'])) {
            $price = get('price');
        } else {
            $price = 5000000;
        }
        return $this->render("mortage-calculator.twig", ['price' => $price]);
    }


    public function actionContent(string | int $id)
    {
        if (is_string($id) && str_starts_with($id, "cms.contents.")) {
            $id = Setting::reference($id)->value;
        }
        $model = Content::find()->where(['id' => $id, 'status' => ContentStatus::ACTIVE->value])->one();
        if (!$model) {
            flash("error", "No Content Found");
            return $this->redirect(['/default/index']);
        }
        return $this->render("content.twig", ['model' => $model]);
    }

    public function actionContents(string $type)
    {
        return $this->render("contents.twig", ['type' => $type]);
    }

    public function actionCategory(string | int $id)
    {
        if (is_string($id) && str_starts_with($id, "cms.categories.")) {
            $id = Setting::reference($id)->value;
        }
        $model = Category::find()->where(['id' => $id, 'status' => CategoryStatus::ACTIVE->value])->one();
        if (!$model) {
            flash("error", "No Category Found");
            return $this->redirect(['/default/index']);
        }
        return $this->render("category.twig", ['model' => $model]);
    }

    public function actionCategories(string $type)
    {
        return $this->render("categories.twig", ['type' => $type]);
    }

    public function actionForgotPassword()
    {
        return $this->render("forgot-password.twig");
    }

    public function actionChangePassword()
    {

        $token = Yii::$app->request->get('token');
        return $this->render("change-password.twig", ['token' => $token]);
    }
}
