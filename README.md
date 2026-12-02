# Oceanite

Oceanite adds a new material and custom diamond equipment to Axolotl-PM. Its custom item definitions use the current [AxolotlBucketLabs Customies](https://github.com/AxolotlBucketLabs/Customies) API.

The original plugin was created by [DavyCraft648](https://github.com/DavyCraft648). This fork updates its server and Customies integration.

## Requirements

- Axolotl-PM 5.51.3.
- PHP 8.4 or later with the `zip` extension.
- AxolotlBucketLabs Customies loaded during startup.
- ResourcePackManager 2.1.0, bundled into the Oceanite PHAR.
- DevTools 4.1.3 to build a PHAR.

## Install

Build Oceanite as a PHAR with DevTools and copy it into the server's `plugins/` directory. Install Customies as a plugin or PHAR. ResourcePackManager compiles the pack under `resources/Oceanite/`, registers it in the server pack stack, and requires players to accept it.

## Items and recipes

Craft an Oceanite Ingot with a Heart of the Sea, four Prismarine Shards, and four Gold Ingots. Combine an ingot with any diamond armor piece or tool to craft its Oceanite version.

The armor grants Haste underwater with the boots, Resistance underwater with the chestplate, and Water Breathing underwater with the helmet. The boots remove Slowness, the chestplate removes Wither, the helmet removes Mining Fatigue, and the leggings remove Darkness. The leggings also remove Mining Fatigue underwater.

Set `register-recipes` to `false` in `config.yml` to disable the recipes.

## Build

Check out the pinned ResourcePackManager source before installing Composer dependencies:

```sh
git clone https://github.com/AxolotlBucketLabs/ResourcePackManager virions/ResourcePackManager
git -C virions/ResourcePackManager checkout b8e065754b92e6a98c2db7ce9a3d3182e6fce7c0
composer install --no-interaction --prefer-dist --no-progress --no-scripts --no-plugins
```

From the server console, run `/devtools build plugin Oceanite`. The GitHub Actions build checks out the same ResourcePackManager revision and produces a PHAR with the virion bundled inside.
