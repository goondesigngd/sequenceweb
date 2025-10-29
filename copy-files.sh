
find . -type f  -name "*.js" -exec rm -rf '{}' \;
find . -type f  -name "*.css" -exec rm -rf '{}' \;
find . -type f  -name "*.html" -exec rm -rf '{}' \;
find . -type f  -name "*.txt" -exec rm -rf '{}' \;
find . -type f  -name "*.ico" -exec rm -rf '{}' \;
rm -rf assets
rm -rf engine


cp ../sequenceweb-frontend/dist/sequence-angular/*.css .
cp ../sequenceweb-frontend/dist/sequence-angular/*.html . 
cp ../sequenceweb-frontend/dist/sequence-angular/*.txt . 
cp ../sequenceweb-frontend/dist/sequence-angular/*.ico . 
cp ../sequenceweb-frontend/dist/sequence-angular/*.js . 

mkdir 'assets';

cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/dist assets/dist
cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/img assets/img
cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/js assets/js
cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/less assets/less
cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/vendor assets/vendor

mkdir 'assets/themes';

cp -Rf ../sequenceweb-frontend/dist/sequence-angular/assets/themes/original/* assets/themes

mkdir 'engine';

cp -Rf ../sequenceweb-backend/App engine
cp -Rf ../sequenceweb-backend/crons engine
cp -Rf ../sequenceweb-backend/resources engine
cp -Rf ../sequenceweb-backend/routes engine
cp -Rf ../sequenceweb-backend/vendor engine
cp -Rf ../sequenceweb-backend/index.php engine
cp -Rf ../sequenceweb-backend/.htaccess engine
cp -Rf ../sequenceweb-backend/favicon.ico engine
cp -Rf ../sequenceweb-backend/favicon.png engine

cp -Rf ../sequenceweb-backend/tabelas engine
rm -rf ../sequenceweb-backend/tabelas/backups/*

mkdir 'engine/users';
cp -Rf ../sequenceweb-backend/users/sch_unew engine/users
cp -Rf ../sequenceweb-backend/users/sch_unew/.env engine/users/sch_unew

git add . 
git commit -m "Deploy de projeto por pipeline."
git push



