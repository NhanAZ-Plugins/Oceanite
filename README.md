# Oceanite

Oceanite adds a new material and custom diamond equipment to Axolotl-PM. Its custom item definitions use the current [AxolotlBucketLabs Customies](https://github.com/AxolotlBucketLabs/Customies) API.

The original plugin was created by [DavyCraft648](https://github.com/DavyCraft648). This fork updates its server and Customies integration.

## Requirements

- Axolotl-PM 5.51.3.
- PHP 8.4 or later.
- AxolotlBucketLabs Customies loaded during startup.
- DevTools 4.1.3 to build a PHAR.

## Install

Copy the `Oceanite` folder into the server's `plugins/` directory and install Customies as a plugin or PHAR. Oceanite adds its resource pack to the server stack and requires players to accept it.

## Items and recipes

Craft an Oceanite Ingot with a Heart of the Sea, four Prismarine Shards, and four Gold Ingots. Combine an ingot with any diamond armor piece or tool to craft its Oceanite version.

The armor grants Haste underwater with the boots, Resistance underwater with the chestplate, and Water Breathing underwater with the helmet. The boots remove Slowness, the chestplate removes Wither, the helmet removes Mining Fatigue, and the leggings remove Darkness. The leggings also remove Mining Fatigue underwater.

Set `register-recipes` to `false` in `config.yml` to disable the recipes.

## Build

From the server console, run `/devtools build plugin Oceanite`. The GitHub Actions build uses the same DevTools release and produces a checked PHAR artifact.
