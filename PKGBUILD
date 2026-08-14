pkgname=phx-cli
pkgver=3.0.2
pkgrel=1
pkgdesc="CLI companion for PHX framework."
arch=("x86_64")
url="https://github.com/andreapeverelli/phx-cli.git"
license=("GPL-3.0")

makedepends=("php" "composer")

depends=(
	"librsvg"
	"imagemagick"
	"inkscape"
	"svgo"
	"phx-core-palette"
	"phx-tonal-palettes"
	"phx-color-states"
	"phx-font-metrics"
)

build() {
	composer install \
		--working-dir=.. \
		--no-dev \
		--no-interaction \
		--prefer-dist \
		--optimize-autoloader
}

package() {
	install -dm755 "$pkgdir/usr/share/$pkgname"
	cp -r \
		../composer.json \
		../LICENSE \
		../vendor \
		../src \
		$pkgdir/usr/share/$pkgname
	mkdir -p $pkgdir/usr/share/$pkgname/config
	cp ../config/svgo-config.js $pkgdir/usr/share/$pkgname/config
	install -Dm755 ../bin/phx $pkgdir/usr/bin/phx
}
