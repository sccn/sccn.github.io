---
layout: default
title: Tutorials
long_title: Tutorials and other documentation
has_children: true
has_toc: false
nav_order: 3
---
![Mugs from the 17th EEGLAB workshop](/assets/images/tutorial_image.jpg)
# Welcome to the EEGLAB tutorial

This tutorial is an introduction to basic EEGLAB functions and processing. 
You can also refer to the [Online Workshop](/workshops/Online_EEGLAB_Workshop.html) that includes a list of videos presenting EEGLAB.

The EEGLAB tutorial has 11 chapters, listed below in the order of a typical analysis: installing EEGLAB, importing and preprocessing data, rejecting artifacts, extracting epochs, plotting, source analysis, group analysis, and writing scripts. The *Concepts guide* that follows introduces more advanced and technical elements of EEGLAB, such as its data structures, independent component analysis, and statistics.

<h3><a href="/tutorials"><span style="color: black;">EEGLAB Tutorial</span></a></h3>
{%- assign children_list = site.pages | where: "parent", page.title -%}
{% include toc_nav_recursive.html nav=children_list %}

Note on MATLAB 
---------------
If you are new to MATLAB or need a refresher, do not hesitate to consult the material on the [Getting started with MATLAB page](/tutorials/misc/tutorial_matlab.html)

