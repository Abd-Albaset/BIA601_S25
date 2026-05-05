    <section class="relative w-full max-w-4xl mx-auto shadow-2xl  rounded-2xl">

    {{-- حاوية Swiper الرئيسية --}}
        <div class="swiper swiper-main w-full h-[300px] md:h-[500px] lg:h-[600px] bg-secondary-bg rounded-2xl overflow-hidden">
            {{-- شريط رقم الصورة فوق السلايدر --}}
{{--            <div id="image-counter"--}}
{{--                 class="absolute bottom-0 left-0 w-full py-2 text-center text-accent-yellow text-lg font-bold--}}
{{--            bg-black/40 backdrop-blur-sm shadow-[0_-4px_10px_rgba(0,0,0,0.4)] z-30 pointer-events-none">--}}
{{--                1 / {{ count($images) }}--}}
{{--            </div>--}}

            {{-- غلاف الشرائح --}}
            <div class="swiper-wrapper">
                {{-- Generate 5 mock slides --}}
                @foreach(range(1, 5) as $index)
                    <div class="swiper-slide relative" data-image="https://picsum.photos/1200/800?random={{ $index }}">
                        {{-- Mock image using Picsum --}}
                        <div class="absolute inset-0 bg-cover bg-center"
                             style="background-image: url(data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMSEhUREBIWFhU
XGBkaGBgYGBkgIBgeGx8YHR4YIB0aHiggHR0lHRcdITEhJSkrLi4uGx8zODMtNygtLisBCgoKDg0O
GxAQGy0mHyUrLS0yMDAtLS0tLy0tLS0tLS0rLS0tLS01NS0tLS0tMi0tLS0tLTAtLS0tLS0rLS0tLv/A
ABEIAMIBAwMBIgACEQEDEQH/xAAcAAAABwEBAAAAAAAAAAAAAAAAAQIEBQYHAwj/xABEE
AACAQEGAwUFBgQFAgYDAAABAgMRAAQFITFBBhJREyIyQmEHUnGBsRRikaHB8CPC0eEVM3
Ky8UOCJFNzkqKzFiVj/8QAGgEAAgMBAQAAAAAAAAAAAAAAAgQAAQUDBv/EADYRAAIBAwM
BBgMGBQUAAAAAAAABAgMEERIhMSITMkFhsfBRcfEFQkOBocEUM5HR4RUjNFKy/9oADAMB
AAIRAxEAPwDpYWFhb15nB2FhYxaigAWMWFjtCgWFLHSxi1AhWOwsoC1FZCsdLHSwtCgUsLH
S0VjuMLAOVaGQjIbAe83p0G/4kBOcYR1S4LinJ4QMcxgQDlWhkIyGwHvN6dBv+JFq9nfApUi/X
8Eyk80cb+TpI49/ovly3yUvZ3wKUIv1/UtMe9HG2qnZ3Hv9F0XLfw6Fzk99dsip/P52wLm5lWl5G
jSpKC8zpeYyyMoYqWUgMuq1FOYV3GtsLxzB3ucrQ3k0Jq0cudHHXc/HcE7ihO7RyBhUWj+IMEi
vkJhnXLVWGqNsynY/XQ2q3uOye/DBr0e0XmYXJzhQHpT8wfdJOQ/e1mUoZTQn4Hr62keIMN
nuMogvChk8jAUEiZUIOxXpqpPQisXHeEJIYGmxrp+mdtqFRNZ8DLlDG3iAyG2iez3jvlpdb43dyEc
p8tdEc9Dsx00OWmbSd1ipOlpDA8XSJjHMoaGSnaDlBOVRzA65BmGR8xNCaWC4hGpAKg3CZ6
MsVqb7N75MySxFu1u0ZAgnz73vRipJdU8PP6EegkONuL4cNh7SXvSNXsoq5uRueiDdvlmSBbC
nHTLBrxllZIX2p4nHdsNlhnkDyzUCKdTQqS9CTQLTmrpUgDUC1H4fjK3aIMKHlFQdq50+VaWhYI
Zr/Ob7fiWZqFVIoAB4e75VGy/M1JtalXK2x9n28oZnLxFa9RPZAtCYvibcwu92BaViF7oqQTooG7
n8rHjGKNzC73YFpWIXuipBOigbufytpHs/4IW4r2s3K17ZTvURA6qDuT5n30GWtXl7p6Ic+L9+18
y6NLO7D9n3Ay3Je2nAa8sMzqIgdVU7t7zb6DLWxCR1c5VbcVykABzXow6dLP4ZK+hGosckYbX
bQ9D1HrbFGzlNEkyFSFdGBDKaEMNCDt6WybHPZdPJeUiglpc2PMzse9EF/wCmQf8AMOfcJ0z5
tKtq7QFW549/GvX7w+99bdVYMOZTUH8/T42hCMwzh253eJIY7vHyoKDmQMTuSSRUkkkk+th
aRCDan0sVrIY/Y7Cx29cZoBYxYhZVqKBYxYCxi1FAsYsBZQtQIVLHY7HaAhUsdjAtE49jK3ccq0aUjI
bAe83p0GpPzICc4wjqlwXFOTwgY7jIgHKtDKRkNgPeb06Df8SLP7PuBzH/APsMQBaXxpGwzXo7
D3+i6Llv4T9nXAhQi/X8FpieaONvIdpHHv8ARfLlv4dLtgXNzKtLyNGlSUF5jd+8A6Gp2zyPUWA7x
5lybRgf1/Q26RxBa0FKmv76WUBT5/nZU7BgWFhYWhCN4hwOG+wmCdcjmrDxI2zKdj+R0OVs
A4nwCa4zGGYVBqUceGReo6Hquo+FCfSNoziLAob7CYJ1qDmrDxI2zKdj9RUHKzNvXdN4fBwrUl
NZ8TzpdZV5Sr6HQ00I0tZ+AOCGvz9rLVbqpzbQykeReg6ttoM60lME9lcxvTJeyBd0NedTnMNgo
Bqn3icxoK+ITHtA44jucZulzIXlHIzJQBAMuzSmhG7eX46N1a+doP5vwXv3uLwpY3mvy+Ivj/jeK5x
fZLnReUchKUAQDLs0poRu3l+Oma4dcZb3IL1fGZ8gEVyT3R4a1zCjZfWpzNkYLhDTsLxeBlqiH8m
I6dB8za5RQ0t2trVPEpLbw8/N/wBiqlVrbO/vZCIYqWh8ZxVuYXa7AtKxC90VIJ0UDdz+VlY3izc4u
12BaZiB3RUgtooG7kH5DO2i+zzghLivaz8rXphnnXsgdVXqfeffTTWXl5p6Ic+L9+18w6FHPVIP2e8
DrcV7aajXphmdRED5QdyfM2+gy1tq97I5SL+f9QbKeA84dTTZgdxn+BFbLkjrTYg5H9LY46JVeYg
kFWGv9K7i3awsLUQFm00ZQl4xWtOZa6+o6NT8fwo5sLQglaEA01zzH9c7CyrC0IYxYxYrKFvWm
aHYCwsYtQLDsYFiFlC1AgAsqxWULQFgsYFgBZF6mEaO50VWb8AT+lqbwURuP40LuvKtGlYd1dl
HvN6dBv8AiRZvZ3wKUIv1/BaYnmjjbyHZ3Hv9F0XLfwwfsmwyKRZsVvffaN6KKVAYKrGSm5AZQ
o8tPgRa4OMZO3LOP4Jy5MqqPerueo0tizdW7bceF7/qaEIxpLfkvdetjtxu06uodCGVhUEW6Bhp
+xZAZFWFhYWhACwsLIdjQ8tCc6VOVfW0IFeGYCqAE9PT9/s6WOCYOoYVz6/S3EzsynkFHHlPpt
89K2r/ABrxVBhkRnkzmdaJEG8ZG56Ktc29aCpIBhAe0TimG43V+0c9pIrLEqNRySKc4PlVa1LbZU
qSAcUwLBmmYXi8DLVIz+TEdOg+Zs6ud0nv05v1/PMzUKIRQADw93yqPKvzNSbWqiopZyAAKk
na2rZ2u2upxzj92IV66ziPIUUNLdDaJuF5vd8dkuMJYLqaLkDoWLkKtdlzP0sLxe7xdZRDiERj5h3X
NKdK1UlSOpGlRUZ1s0r2k5ac/wBjn/DzSzgR7J7woxG9FwDPyzdiGNKtz5gE6Hk0+7zbWsL4lOJz
MzESg0NdvuU930/5tQuJcJdZftN3JWVSD3TQkjQg7MKZG1x4Y4hjxVOSSiX5B8BOBrls43HzGW
SqQxb1XGotn4+/1Gc9pBOPgabgOMpeUqMnHiXp6jqPW0pbKLtNJDJzKSrqf+QR09LaJgeMLeE
qMnHiXp6jqLcLq17Pqj3fQKlW1bPkkrHYWKyQwHZCSgkgajX9/vSx9qK8tc6Vp8a/0P4GzWZVZj
y5SJpXKoNPxGnzFoQeWFo6bGrvGeSe8QxyCnMrSKCKgHQmuhsLQhlQsdiFlW9YZgYsdisdhBD
FlWIWULQEAsoWKzDGcWWBdi5HdX+Y9FH52Gc1BapcFJOTwh7PeETN3VenMQK/jZPOkqMF
ZXUgg0IOu2VnfB/ALTqb3iPad8VSIHlZhsWOqg7ICKb60B8WcCNdR9swwuwUfxImJYleo8zDqp
qRqNKWzP8AUlq3jsNO0eOdyn8HcRyYNeGu94UvdJTmQMxTIOOrAZMu4ApoK6BjWDpyi83Vg
8DgMCpqADuPu/T6UuRIb9Ccv9S7odjX6Hf8RZrwfxTNg832a9VkuchO1eWurqOvvJvqM9ecoyt
5dpS3iwoTVRaJ7SL3w9jbXdqGpjPiXp94evpva/dtzoHhIINCPveldulbU2/4eigXm7Uku8i17py5T
uD0+liwjEWuzChLwtr6Hf4MNxv+FirU4V12lPn18vn6lQqOm9MuC7wS1FaEdQdv3+X07WaQh
HKyo2RGo8w2B+H47Wc6fD6WzHyOJirNJIzGSy1K7qOu5H1+XrWzu1b444whw2HtJO9K1eyir
QuRuT5UG7fIVJAtCznxvxXd8NiE8g5pmBEUdaF/VuiDKrEZaDMgWx65XOe/Tm/X8lmahRCKAA
eHu+VR5V+ZqTY7jcp79Ob9fyWZiCiEUAA8Pd8qjyr8zUm1sosal3ICgVJO1tO0tPxKn9BC4ufuQE
0WNSzkAAVJO1ofD7lPi0/ZQ1SBCCzkZKPebqx8qfM+guFynxafsoapAhBZiMlGzMN2PlT5n0vD8
QwYcUulyiDxof4zVzY70Pmfck5ZcvwG6unU6KfHqHb0NHVLktPD2HwQwCC7KyKpzrkzHI87b1a
m4GWwFLMvaBdoHuEzXpCyxqWXl8StopUnTM06UJrUWdo4kUXq6vVWzYAeKldRrUVIK7HM
Cooz6sc8bIyhkYFXRhqCNCDqCN9DtbN8Rw87YNiwUCKY9zRWPk9D9z12+GnHHcHeNxeLsSsik
N3TSpGhBGjDY2nfaBwQ9wftYqtdmOR1MZPkb06Nvoc9YfB8VCgRSnuaKx8nofu+u3w00KFeM
49lV48H8BapTcXrgXThXiNMVTs5KJfUHwE4Gpps43HzGVQsp9rdJA61SRcm9SMtPgMxbMsdw
d43F4u5KyKQ3dNKkaEEaMNja98J8TJiidnJRL6g+AnA1NNnG4+YyqF6xk6Euzq93wZynHtFqhya
XguLreFqMnHiXp6jqLPLyzAVTOmZG7DoPW2dXeV4n5lqrKf+QRa9YPiizrUZMPEv6j0svdWvZ9
Ue76B0LjX0y5HBAkAIyI0O6n1HTIH1ytSPaJx8LgnYxcr3xlpkKiIHRiN2OyfM5UBL2kcdR4eDFd6N
e3AGWYjB0Zhu5rkvzOWRye4XIgter2xMhJYljUgn/c5/sPXjQoOq/LxfwGJT0oYtgs8xMssvfclm5h
zGp6tXM2FpI4hMc0UBdhyFvzGVbCzWqzW2H7/M54qFwFjsQsdtsTYYsqxWMWoBihYxYrR+M
4ssC7FyO6v8x6KPzsM5xhHVLgpJyeEHjOLLAuxcjur/ADHoo/O1g9n3A7Owv+IAliQ0cbD8JHG1P
Km2pzoAXs+4IZmF/wAQBLEhoomH4SONqeVNtTnQDRJL+oamvU9LYFzcyrS8jRpUlBeYkvIs9Ce
ZGGnKe7Su4yHqTrlTTJGNpJLdZlujgStG4jcHLmIIHeGme+1nzqHUqc1YEH1BtHmZoHo5JjYkljTI9
ajQda5ACoyyVQ7HnKGSW6ykEFJEPKyMPxRh0/sRazukN+hII/1LujbGv0O/4i2j+0DghL+naw8q3
lR3W2kHuN+jbfC2IQyy3WYggpIhKsrD8VYdPX4EWbtrns+mW8WLVqOvdck7whxRNg832a9Vk
uchO3hrq6jr7yb6jPXR8Uw5eQXi7MHgcBhymopsw9M/l9KKyQ36Egj/AFLujbGv0O/4izLhHiebB
5vs16rJc5CdvDXV1HX3k31GerEou3faU94s5Rkqy0T2kjRcDxZoGoc4zqvT1Hr9bXiGYMoZTVToR
am3/DFZVnupEkUgDKUzFDoRTUfSyMX4hjwe6l5zzTSVMcNdSNz0UVHM3wAqaVG67KcVUi9y
W/aQk6clsSvG/F8OGQdpJ3pGr2UVaFiNyfKg3b5CpIFsew+4z36c3/ECWZiCiEUAA8Pd8qjyp8zU
mx4dcJr9Ob/iBLOxBRCKAAeHu+VR5U+ZqTa3d2NS7kBQKknYdbdLS0+/UAubn7kBNFjUu5AUC
pJ0A62g7jc58Xn7KGqXdCCzEZAbMw3Y+VPmfQXG6T4xP2MNUu6EFmIyA2Zhux8qfM+ly4tZsP
uUcGHpywNUSTA1YE01OvM/v/AClRYLm67R6Icep0trbQtUuRtjOOQ3OMYfh9AimkslcyTke8K
EtXxNsBQelHxW8TtJ9khjpIKcwWi0pnSpIPQ5taV4Uw3t5V1EaULN9F+f0+VrXxJw2Wka+Xc8sq
pRq5hwuhI3IpX1oBtZOcdOyHYvOzIPg3iOWBRKVPKSVkj0qVNCQK91hSnyodqafcezm5bzA/db
M08xGxzypuCNts65JdroI4xElXYkknUuzHWnUm1+4auH+HQPLOxLyUPZqcgRoAK0LZ5tpoNqk
qsVjL5KjlvCLXebukiNHIoZGBDKwqCDqCLYP7QOCHuD9rDVrqxyOpiJ8jdR0bfQ567vdbwsih0NV
P7oehsd5u6SI0cihkYEMrCoIOoItxRbR5vwfFQoEUp7misfJ6H7vrt8NOWOYO8bi8XclZFIbumhJ
GYII0YbG2w3X2Z3ApMvYupaqqxkLFKZgpX161rTUg2zqa5S3K8/4feaMCKxON1zp/2nlIofCQRm
KWft60ai7Gpx4P4C1Sm4vXEnOGOMIcQjC3l0hvaZczEKs1Pjkr9V/DLJXXEvGkGHRGO6SJNe5BT
mQhlir8Mi1dF3OZyoDSMU4Yjdi3eVjqVOvxBBFkXTBYbuO1ck8vmbMj0AApU6ZCturta2NDktP
x8jmpU9WtLcb4fcSC16vbEyEliWNSCf9znr8h62PhHhiXFJed6x3aM5n+Rdi5GraKPz5cOYC2IOZ
527G5w+N/5V6udzny1oKk56xgt9heFGw8dyGqmDwkD4V8R1BNa571srWrLT2dPur9fmMQhv
qlyS10iWBFhhQJGgoqjYfvOu9hbtBfY3UMHWh9R+FisodTI7AWFgLesMtirKFk2j8ZxZYF2LkZD+
Y9F+v0Cc4wjqlwUotvCFYziywLsXI7q/zHoo/P6WD2fcDszC/wCIAljRo42H4SONqeVNtTnQAez3
gZmYX/EFJckNFEw/CRxtTyptqc6ASGK+1W6wX0XWheIVWWdTkjbUA8SrnzEdcq0NsC5uZVpe
Q/SpKC8yzY9i4iohNC1BXrXYWyrF+M3kkF3EbrHz0kK1LECvdFKUqRTqRpS2v3+5RXiMVoymjI6
0NKjJ1PSh/A2zpuHZo5xdkTvMSVfVaVzkOnXTWp9a2z6spR4Q3DSXDg+dhBEtWYEVHMSStSTy
knPug8ufS1kZQRQ/un6g2jbhAkCLGjZ+HnypzA+E00JNfn626wVjNAKKall9w9V6qem1bdkttzkO
7vCEUKNBaoe0HgdL+naxUS8oO620gHkf9G2+FRa5KwOYNfhY7Qh50wzh7EYjJKl1mXsR3+ZSA
w3UA/5g37ldKja0tywX+A5VHmXdDsQfzDb/AIi24Xq8ci81Cfh9T6Wx/jy4Jc8Vu73ccgvI/iRjSrM
VJpsCSG+Kk72btq7g9D3TFbiipLUuUVvCZsXw6sVzk54iSQD2ZAJ83LJ4T15TQ727XLBJ7xP9rxKTt
ZcqAmoFNK0AUAbKo5QSTa3tALBykal3IVVFSToBbRjZ0oS1fQz5XdSS0iO7GpdyFVRUk6AWr9y
us+MT9lDVLuhBZiMgNmYbsfKnzPoLndZ8YvHZQ1S7oQWYjQbMw3c+VNtT6argMcEC/ZLopCR
+JqeJtCS3maozPpTbJK7u9fTHj1HLW10dUufQeYZg8d2gW73T+GFoa6ljuXPmrv8A0FLKN3WX
mUqAGqJo2FQ1RqK6g9d62cCypk5wKHlcZqf3sd7Z+R4zm+3I4SzDld7pK/Msi95oWIp2b7lTQcr
+tDnQlgeLZZFMSLQNRUC15s8qU3J0oNM9batLAJEKyoCGFGU5g11HqLVa48NXbDTJezzOa0jD
Z9mDlyg9STTnOdMuteimuWRJvZAwLB0uafabznMR3Vy7lfKPvdW20HqwxXEeas07hVG5NFUd
M/2bR8/EyTysHcFhoq07n3f6772g+Jr8j8kEiA80lAA2WYopOWveyHqLDNTa1tbDEJU6fTlai4cO
44g78EiyJWjBT+6Na8XedZFDoag/unxtmeF4LDdyGhBUgMhIOUg5gVZgQO8tCKjY7ilrLw2ZFZn
5gsIBMhbTIV+RG52HysCYVSGY6nyWK/xBlq0hRVqWNaZbkmopTWu1sQ4qx9MRxWNrvnFAo
HP73KWPN8CzAAHYE26+0HjiTEZDcriSLuD33z/iU8x35K6LqxzPo1wu6RXSIsxoozLHVj+pOgHys/
aW7lLXLZL9jOrVcLSuSWvs6RoXkNFH7oOpPS0ZgOCviLteLw3Y3OHxN/Kp3kO5z5a0FSc+mAYJL
ikjTzc0VzhqWI9BUqtNXI1IryjIZ69se4hE4WC7r2V0iyjjGVaedvX+u5JNulxcOu9Me76g0qWhZfI9
x3HopI1jjUxXWKojjAAHdJHMxzJO9KHWupraG4V4nKXgtCeVq90bOo8rZ1JNK/0tYLvwibxh7q1
EkkIdCamlKajYMo0HpuMoj7HKJYEePsvs6OGrQklwKINwAM69bKRynpGXusmjJjeHTASTBVkbx
KwYkEZaqKHTWwtnkpFTYWPsIgamPLAWFo7GcWWBdi5GQ6fePRR+f09DOcYR1S4M/DbwhW
M4ssC7FyMh/Meij8/pYfZ7wMzMMQxAEsaNHEw06SONqeVPLqc6AD2ecDMzC/4gpLkhoomG
nSRxsR5U8uROdANAlxdFemq7t0/tbz9zcyrS8h6lSUF5lK9pvEE4cYdBzRGVOZptOcadnG1aDozV
FKgZc1bZWuHxBRJIHWJQQG5dWGXJXS3oTiDA4b5D2UuniR18UbbOp+emhGRyti+M8MYhJel
w3swSx5+1APZsi90S18qjmzTxczb1BKe/gdcLOWSfsd4pvAvH2AI8t3arDrdx75qaBDutdTlUkg7D
f4maNlifkJBAYeX+23paG4YwCDD4RBAasxHPMQKyODShppuAu1dzU2l4w0eZyjzJB1Q11B05d
6bflY8tPJSW2Cm4ZM91YowJ/wDNiJ1GZ7RT8N/+RdbiY3RGQ8wpkTr8D6jSlm2KYasyhlNGGaO
Nq7eqmzfhzDZIudpDyhvINP8AV6elP6WbrThVhr4l6+/8PwOEdcJ6eUS8MISoXIE1p0+HQW6W
FoLi7imHD4DNMak1EcYOcjdB0Ubtt+AKQwHxfxRDh0BmmNWNRHGDnI3QdAN22+JAOO4SZ7
/e/wDEb4c/+kugAzAoNkAY06klvUtoo58Tn+2341U/5ce3LsANkGw82p1zt68sSF3IVVFSToBbTt
LX8SfvzM+6uPuRHE0yopdyFVRUk6AWrFzus+MXjsoax3ZCCzEZAbMw3c+VNtT6FcrpPjN47GG
qXdCCzEadGYbufKm2p9Nfw/DIrpGl1gUxx0FHBzL1zLnctlnvppQWC7u9fTHj1CtbXR1S59Cm4ni
8F1iOH3D+HGnMss1QO+MmAY05pAR3jtQju5UicH4wW6qsQZTygBv4bAha9dwK5G1l404Q+2
oWAZZU8QUACbLauXNlrX0Ppl4usZiN2SJ45QoBqpDAtQ1eoyooqQO8agb1sjhYyxzdvCLdefaXe
ZFaSCFFjQ95mz101I1NBQA5kZ20fBL8Z4IZ6UMiK9OnMK28+4HhTmYLMrsimixnmpJnkKeZWa
hNNa71t6Bus7QwK96p2lPCtNaeEUy/QetgydH5EsG+FToOto1xzqedKlgVlhOYbQEiuooRplmNC
TWtXu/u8naFqMPDTy+gtYMPv4vCgV5Jlz9Gp6bjqLBGom8BSptLJlvFvBzYcxmu4ZruxoupaMny
N1HRt8gc82lcNjQKSRWRlUMxz5wtaL0yLMR8bak8QdOWRQQwoy6g11GeotSr1wcVnr2gW6g
FmYnvIBqueVPvHQVrmM2Z1ZSgog28IRm5NicJuJmqzHkiTN3JoMsyATlpqdrUTjrjJr+3+H4d3bq
vibP+JQ+I78ldF1Y5n0LjjjBr83+H4d3LqnibP+JQ+I78ldF1Y5n04XC4xXWIsxoozZjqx/UnQAfAW7
2trr6pbRRyurrfCCuFxiusRZjRRmSdWP6k6AD4Czvhfh2bF5u0krHdIzmR/tXYuRq2ig/inhvAJcVl7
WWsV0jOZ/lXrId20UGgz11yG6IEjF0Aj7AEJHopFKUp1PXrrrWxXNzr6IbRX6nKlSx1S5Ol2uojCw
RKIhHlEq+FkqKjPzdTrXPPO1G4r4TCSJfoYj2YcNeIAKkCvedQNQNSo2zA2tosMiTChA5kIqNeVh0
OWmYrlvYQs1TG4zGat7w61p4uosmm1wd2UVeK4Y1V1YSK4qoQg70r0FPX13yswmkfELzywK
NAC1DQKPO36DXQWecTez0tKJbjyRh2/iKcgtdZFp+a9dLOXvcNyj+zXYjL/NlJzZtNev5DQb2NTU
VlchRg5vCHqXDD4h2boJGXJmIJJO+Yy+W2lhaFM6DINUdaGwsOK3wf6ndRt/8Asv6oqmM4ssC
7FyMgdh7x6KPz+lj9nnArEjEMRUliQ0UTjTpI42I8qeXU50Cj2d8CszLf8QUlyQ0UTDTpI4OhHlTy5
E50C2q98bQpeBDSsdSrSg5BugHmAoakfnQ2ZubiVeW3AlTpqCIfj/js3Ob7MImzj5+djyhyTQKp3
A8x1GVqPdOLL5elEMRgEpcHusQeXcAEEA1I71a+lcxrfFPDcGIXfsZhl4o5FpWM7Op6emhHpbH
cI4FvUN9+z8tZFPMGrRCgZOWTqQCO8udMhQ1zUOyZpnB16e78lzlczSMWZuXMQg1OpzCbZ6
k5AVAtacQjdomWJ+Qkd1vd/ttXa0dhGGx3VOzjYmSQ1eZqHtHBzBO3QLtXrW0pdIeWuoB8vu
neh6WtbPIPJSMLne6syMpI0miP/wBin4b/ANiLxcZFaNTG3MtMif19fSzPFsMEgDA8rr4W6eh6q
fys34bw6SLnaTuhj4Bp/q9Plt8rN1pwqw18S9ff+GLx1wnpxlExFEFFFFB0/elj0+H0/tZVoLi/imHD
4DNMasaiOMHORv0Ubtt8SAU8DIOL+KYcPgM0xqTURxg5yN09FG7bfMA4pGk+Jzm+341B/wA
uPbl2AB0QbDzanXMo0nxOc32/GoP+XHtTYAbINh5tTrnb7vDQW07Ozz1z/JCFzc46YhLyxqXch
VUVJOgFoG43SfGbx2UNY7shBZiNOjEbufKm2p9G3tHvZVIYxozMx9eQCgPzav8A2i1h4nxtbvdV
w7CmVUAImnU5s2XOqsPOfM1ctB1FX9w9XZr6g21OMY9rL6DPjvi6O5Q/4XhPdUVE0ynMnRl
Vhq58z7aDTus/Zlx99nAuV+PNdWyRz/0a+U//AM/9vw0rE1yVVCKVKka0+meo6WVimCrBFUy
R8wAPKGBOZpT/AFDInbPW2apLGWPLVLurwz+R6SWXlIBPMjAcj1r0oK+utTrX5WqvG3BwvFZ
7uKTgaZASUpSp2cUyPwB2IoHsr9oDXeRLjeSXgdgsTZkxMxoFpqYyTkNVPppuM8qqAWNKkAfE
6aWjWQ0/FFR4cwsXGBZr3ymcjwrseg25qasMunrFY9icjguCOc5LXwoNz8AKn1p62kOOsFvF6Q
NdpGS9RA0jDUWZdcs6A9K5VqD1FB4Yx6d3kSelY1J8BDAqQpDKNwTmKVFDZaspKOVwd6Li5
YfLHd7keCaGU3ppI2IVlPKBRgaNRQB+uWtrQjlSGU0IzBG1s2xe/CZwFGhJZ92OfoMhWgytqPD
uFFo1Mp5Y40HOxNPCBXM7CmZ2sPZvC+IbqR1PHCLThOJ9pEZJO7yV5mOS5Cpap0HXpbHPaB
xvJiUhuVxJF3B775/xPvH7mWS+Y5n0Tx3xm+IP9gw/u3VaczUI56eY/cqMl1Y5n0a3SCG5xgGtT
nTzOd2P9TQDIdBbVtrfUtU30rxM+tWw8R5HWB4OsShVHqSdWPU2jOM3BmusLNyxsSWPTNF
5v+1WJ+dpEcRhQGaFgh0YGtfhUAH5E25cT4ct7iV42FR3kYaZ6g+h3+HpbTm4VqLhSYnFShUUp
mqdskarDEgjiQURRoAN/jav4hxkIZSIU7URDmmZXUcgoxyB8TUUnl6A1pbKoeJr2F+zu7iRKACu
ZpkBXcetpXhgXpOaIxjkd+aTYgHJlFTy1Irnmc/w8/OTi8PY1YRizebg0cpEwWknL+RpnT9kaWkLV
+41Ygp8QegtMXe/RuzIrAsniH71+WljOZzvUpLdmvdanMpNKPrVeuWRtmnH3CDSH7XduaiH+J
DnRTvIg+dSOmY3FtVljDAg24XcPQrJmRo2zfLY9f3Qoy0vJUllYMAXGyBRWyFhbYL1wXdXdn5W
WprRTQV3oKZVOdhZr+IXtf5F+xfv6EP7ROJJUb7HCrqXA5n0LBsuSP6E/K1J4j4cmjkDP2hHZoYih
yWU+JWOdAM/+2upGey4jh0coUsoJU1RqV5CRSo9KfvpRsWvF7eY4eIe8TVW2KDzk0oF0+Gm
ppZdYeEhkc8F45IswuhVpI2qVprH1P8Ao+hIprS11xGFzE6xPyMR3W93+gOldtbR2CYXHdECIay
P4pCMmYGnLrkK5U2r1Nn0DdnUDwZlhX/LOv8A7fpaSl1ZRWNin4TeXuxaN1YjSaI6/wDqKfh+9
CLzcpFZFKNzLTI9fj62YYthglAdTyuo7j9PQ9VP5fjbjw3h8kXM0ndDHKMaA+96fL+lmK0oVY6+Je
vv6nCGuE9OMom7I0+H0/tZdoHjDiqHDoDNMasaiOMHORv0Ubtt8SAVBkHGHFMOHwGaY1Y
1EcYOcjfoo3bb4kA4miz4lOb7fjUHwJtTYAbINh5tTrmlVnxKc32/GoPgTamwA2QbDfU652d3SF
DJIaKP3QdSeltK0tPxKnHvdiVev92B0qkS88jBQNz9Pj6Wa/8A5JBWh5gOvL+ni/KxcN4DNi03aSV
jusZzI/2rsXI1bRQfx1JuFbkY+wNzh7Omyjmr15vEG+9WuvzlX7QaliC2KhZprq5Ml4rw5b1ACjCo
70bDMVp6agg2qmAYoYmeCZF5iOUq+hpXlboCK5N8rW/HsPbCLx2LN2l2lqyacyCuZoNwTns2o
zqLRXEWBpOgeMitKo4zyP1U2lSEbuOuPeXgSnOVvLTLusVh+Dw15Ju+5/iAqSOVUOhqM+Yjl5S
MswaG1Ovc7zS8pZ5CWog1JJNAoA6nYW7i/wAoDQNVZRlUasPdruDQUPpbYPZ5wOmGoL3fQ
GvbDurkRECPCuxenibQaDKpbLVNxk2x/K0JR+ov2fcDJhqfa73Rr0w7q5EQgjwr1cjxNtoMqlrTDi
4JZbwAY21roo6H0szvV6MjFmIy290WreNcQRRc6qwd0FSqkHlpqSK6jXl1y62vIODS4IaAVPPSv
KxpUA+vw33tWOL+FzJz3u6KPtPZkFMgs2lOb74pkaiuhNMxEezfFb0AwvLiSFjVH90nZesfxzB+Y
GhSSqql2YBQKliQAAMySdKU3tGk9mWnjdGNezTh1Z1aa9I0aQOwZn7oJXMjPQoQQToMwcxk
w474zfEH+wYf3bqvibTnp5j9zourHM+h8f8AG0mJSG5XEkXYHvvn/Ez8R35K+FdWOZ9GMUcVy
iAAqx0G7ndmOw6nbIDYWaoW6lmc9or3hHCrV09MeQRRxXKIACrHQbud2Y7AbnbIDYWtvAH
BLXhhfr+KqaGONh4+jEbRjyr5tTl4i4A4Ja8ML9fxVTQxxkePozDaMeVd9Tl4tYtVxcdp0x2iuEXSp
ad3ycb3dElRopUDIwoVIyI+FsK4hgTDL692jk7WE0Ypq0fNnT1YCh9QRvbe7ZV7VOCHdnxC6gsS
AZoxme6AO0X5KKr6VG9uNOpKEtUTpKKksMpGPYMl4QSRkc1Ko4+h9PTayuCMY5p47ne2EZ5
wOZt+ik+ugY/C0bhGKGI0PejPiX+ZfX03s+x3B0vCCSMitKo439D6em1n6tGneQ1JdS8BeE5UHh
8GvYxiyxL2N3YZZO/SmRAI32PTTXSo3jGxd2STmZTXucqsWNNSQoJ5ANctLZrdsUl5DdJGaMhh
Wh1HSvr1H/Mrhs0kbpE7EtKjGKRpA1AOagZdVHdoTUZCtMssySa8BhYfJ6Hwy+9rGrGlSoORyI
O49DZxHKGrTY0NsQxS9Xy7Tw8kyNISgTswxqc1VOUAgVHlGRFPW2vx3vkgW8XzkiZY+aWjd1
MhzZ7ivx9K2ieS8knYWxbFPbewlcXe7RmIGiGR2DEdSAMq606UsLWTJc/Z9xELxGiRs0q0pVqc0
ZGz0y+e9ajW1oxKF2idYXCMRRW930rsDpXbW3nW4X68YRePtF2NYjk6HwkV8DenRtVPzB3ng
/G4L5AJrs/cOsZ8UTbof06jMZG3WdOVKeJcojmprKK9hF6a7ExuGK1pLGdVP/mKfh+9Da73VUd
UdG5hTJuo6H+lmWMYUJKOp5ZF8Lfynqufy+FuXDdwkiDGTuhjlGNAfe9PgP6W71pQqx18S+H
x9/UXhrhPTjKJeGAKCBWlagdPQeljGXw+n9rKraB4w4qhw+DtpjVjURxg5yH9FG7bfEgFQYBxjxT
Dh8HbTGrGojjBzkYfRRu23qSAcRUT4lOb7fjUHwJtTYAbINhvqdcyHb4lOb5fTUHwJsBsANkGw3
1Oudkd0hQvIaAfug6k9LadpabdpU497sVrVvuxFu6QoXkNFH7oOpPS3DhvAZsWm7SWsd1jOZ
+qqdC5GraKPzLhrAJcWm7SWsd1jOZ+qqdC5GraKPze8e8R1j+wYeBHdkHKSuXaj3V+51OrZ7eLj
d3faPRHj1Co0NPU+TjxvxirKLhhp7K7R5F0JHaU2UjMJXMtqx9PFafZ1x39oC3W9sBOMkc5CW
mx6PT/AN2o3Fsfu9T8bT9xuCqRI+RG58vQ5eaulkpNJDCTb2LZ7YOFZXf/ABCGrqqBZVGqBakO
Oq55jbXQmme4JjBhPK9TEdR7pPmX06r8xnrsfBXGazkXa8ECXyMT/mj1+/8AW1Q9pXAHY818
uS/wtZYh/wBPq6j3Oo8vw8JU6koPVEqpTUliRW+IcDSdA6EVpVHGev1U2jcP4svUatBLI4kVQiFj
zciitOWvxyP9BQ8ExgwnkepiOo937y/qvzGeshxBgizqHjIrSqOM9fqDbQnCN1HXDvLlCkZSoS0y4
IDB8Q7KUyi9GN6klgCS2+fNk1fvVta+G+CBNzM14YwM3NyrQFq55nVSc6kaZ76Z+0Z5ijjlkGoO/
qP6721n2d4TK8cjO5jiITtZagBURa8iHQNV2LP5RTc2zJRecMeUlpLbcohJVIiI4IgRLKDQIFHgQnK
oGp0Uets5404ta/EYdho5LpGApIqA4XIE78mXdXVjmfQcacWG/EYdho7O5x0BIBAcDzHflrmF1Y
5n0axpFcogAKsdBu53ZjsOp20Gws3Qoauue0UL1aunpjyHGkVyiAAqx0Fc3O7Mdh1O2QGwtbe
AOCWvDC/X8VU0McZHj6Mw2jHlXfU5eIvZ/wAENeGF/wAQFVNDHGR4+jMNox5V31OXi1mw
3Fd1No7RXCLpUtO75BYWKwstg7HG989AY9Qake8OldrLgmDjmHz9DuD62TPGTRl8Q0rofT+9
uABJ7SMUbR1OhpSvzA0PrvaYIZl7S/Z/TmvtxTLNpYlGnWRAPxKj4jcWzvCMUMRoe9GfEv8AM
vr6b29M3ecOKr1IzyIp1Go+ds/4m9lcd4n7a7yiAMayJycwruyUYcpO40rnlY6c5U5ao8gyipLDM
1xzCEnQSRkc1Ko4+h9PTayuAMThScwXuNUmNQsragsAApJ8ppQbGtLTnFHDUuFScy80tzc+I0
5kboaACvqAA2mRtCYvgkd4VXU0NKq46H6j0tozpwu46obSXKF4t0nh8GuXW7QXQ9ve5FEqxm
lTlDGOnTpzb6D1ynjDimXF5uxh5o7ojfNjszD3ui+UZnO0MOH5most4ZlGgAO2WXMxAy9LWXD
cOWNQqigH7r6n1sNt9nycs1Fhepc6yx0je7YWiKFVQAPT91NhaZC2FtpRS2QtkaXy6hgQRUHU
WrWH368YPeBebsaxHJ0JNCvuN6e62qnrmDcLNL5dQwIIqDbhcW8a0cPkOE3Fmt8McRQX+AX
i7tUaMp8Ubbow6+uhFCMrSmnw+n9rea8Pvt4we8C83Y1iOToSaFfcb091tVPxIOnT+2a4iHtFS
UyUyiIAz9XrTl9RU+m1vPVKcqctMhxNNZRauMeKocPg7WY1Y1EcYOchH0Ubtt6kgHEP4+JTm+
X01r4E2A2AGyDYb6nXMj2+Izm+X01r4E0AA0AB0QbDfU652F3SJC8hoB+6DqfS2haWn4lTj3uz
hVq/diKd0hQvIaAfug6k9LI4Y4emxabtJKx3WM0JG/3F6ud20UZfFPDPD8uKy9rLWO6RnM/VV
OhcjVtFH57NdruscKJdQqxoByquhX0O/Wu53zrbld3bqvTHu+oVGjp3fJHz4ZBeLo9zgJijA5ByVF
KaZaspOvvZ551tmF+wsxObtek5XQCj1ycVA5lJpWpI7voa6GmuywEt2kRAfIMtcs+UmuRzp8zQf
NviuGw36HlYEEE8jUHMhrSvwNND86EZZ7WRlPBkDYX2f8RwFA6710IG5+Nk3eB7wwVBQbV/
MsevraX4kuE0dIplBYMKEHIr71Tr/a3eO93e6RqskqqZa5ivepTJsjyip1+NgW7wzqtllCpMOjgiJK
M9Mzy+N2GnIailK1/va18G8bQX3+ECyyqPDIKMQMvgTbPL3j6TVUuOdX/hsneyGQFaioOW34
6CJwa4zte2vKKVVSTVsgxOXKDuamtdBYlLkqcdky2cc+zM9r29wKKjnvRMSAhzJKUB7tASV2pllkI
TFcDvGEMqz/xbtJ50Boj7gA5g6mnmGYzqLaPw3xUkrLdb0QJsuXmpRyMwOnOCK+tMrP8AikB
rpexegggET/GoqVIz18NMgebS3WnUlBqUThOmpLDMZxzAkvCh0ahpVHXPI/UHpaJGD3xkED3t
uxHk5nK9ckLcozztYOCSWuo5tOd+X4Vz/wDlzWdYxfY7uvMRVz4V6+p6KNz+ttqVKlUgqs1jYz1
OpCWiJFIkVyiAAqxrQE5ud2Y7DqdsgNha2+z/AIIa8ML/AIgKqaGONh4+jMNox5V31OXiL2fcENe
GF/xAVU0McZHj6Mw2jHlXfU5eLWrZdxcdo8R2iuEOUqWnd8nJ5gK+llRyg6W5SRnmqLcDkcrK
5GlFND+wtzhkqPWy7XkBrAdkNGCwbOo/f62VYWmSjnHd1ViyihOvT400rbrYrRHFHEUNwgM9
4bLREHikbZVHX10AzNpkhF+1DEIosNnExFZF5I1OrOfDQfdI5vTltl/DCH7LHzbgkfAsxH5EWib7e5
8WvH2q95RjKOMV5Qvuj7vVtWPpQWtMK0AFtj7OoSj/ALkvFCleafShPYiywLCwtqnAFisditCAs
disLWWcJ7uDtaOjwSENzLDGD1Cj+lpm3K9XlY1LuaAfn6DqfSwTUeZEWfA5yOkSF5DQD8/QdS
elk8LcOTYtN2klY7rGaEjf7i9XO7aKMh6lwtw5Ni03ay1jusZzI36op3c7tooytskEMcSCGJAkcYpyq
CCoGhHUV11rvvbCvLx1Xpj3fUapUtO75GV6wtJbp9nup7JV7oUZAcvkYa0Op30JrmLRHCl6mjm
N1KMVFeZTrEetdCCdhlmCN62Ilq1WnPTXyygVy1yP700dFA6HIrzCh2Ip/Q/vOy8K+mm4NZT9T
o4ZeRYhXm56d4ihPUevWzW93Qhu1hADg1I9/wBDSlT8f616wSkERyeKhodmA/mpmQLORbg
GQuL4dFiF3KElW8rAd6J6dDSo9NCPkRgHFGF3i7TtDeqlxo2oddmU7r9DWudvR16u9CZYx3wD
kSaGtKmm5otP3nFcQYFBil25JBQ6o4Hejb06jYjQ/EAgotJlSy1g8+8Pzqk8ZcVAbpWvQUod7aBfL
y5YFSGyOYIOtPXP5G1WPDd4ud5Mc45CMg4FQynzJ1qPwzr0toPDeCJytfL0RFdlHNmaBqan/R
9TplrU8NhQemJ1wHCawvPfpeW6grI3NRebszzA1GYUHoc6AZjWjcY8VTYxN2MHNHc42+bH3
m6t0XRdTnZPGHFMuLzdhBWO5xnpTmI0Zh73uroozOdikkiucQAUVp3Err1YnpuW/WzltbJrtK
m0V+ovWqvOmPI8mvkdygVAM6URK603J2HVv1Np32f8ENeGGIYiKg0McbDx9GYHSMeVN9T
6l7PuB2vDC/4gKg0aONh4twzDaMeVN9T97WrDc3LqvC2iuEXSpKG75EvXX8rc5pwq82u/y3t0d
ailojFIpDE6xECTlPLXSvrTY2WSyjsmtSzwNL9xLABXmBeoAiDLz5tQGlchnWvS3TF8VWDkBzaR1
RR0LmgZqZ8ten0qRmShCLw87FL5CWJiZRXuiqkIDRwwoQQcsvncuGy73OKSSMsyPzI8jc7syjl7
Qu2lKstenSpNilCOHpz0vDb2WfL4rz/Y7KW+3D4XjjzJO8Le4pVku7RzR0AljdgrDM1mRzkFoc0Ip
3MszadwrEEvESTxGqOCQfgSNsjmDmMjqLUC9Yr/AIlMsKKwuhakpVj/AOIIpzKp2hFBzEeKmW
WZ0C4IFXlUAKtAABQAdANhlaTg44yck9WWObCwtEcUcRwXCAz3hvREHikbZVHX10AzNuZQO
KOIoLhAZ7w2WiqPFI2yqOvroBmbYLfb3Pi14+1Xs/w9I4xXlC18I+71bVj6UFhfb3Pi14+1Xv8Ay9I
4xXlC+6Pu9W1Y+lBax3W7hRbVsrLV1z48ELVauNkC63cKLOLA2K2yLAsLCxWsgLCwsLQsFhYWF
oQO1W4vY9ogqacjGnrUCvxpYWFkr/8AkP8AL1OlHvnoDAYFW6wIqqF7JO6AAM1BOQyzJNk3
U5QHerD5UbL4ZD8LCwt50dOsYyk9JDT0yXTpqfxs9sLC0IR+N5REjUEEHpnqOlnsZyX4D6WOwt
CCrHYrC0IVf2gQq0UHMoP/AIiMZgHJq1HwNMxvap+36QrdrsikhTK1VBoDyrlUDI026WFhayM
p/C6AQRUAzQE/E5k/E25YSgkxeNZAHU3iNaMKjlop5aHapOXrY7C2te/8eH5ejE6H8yXvxPRNis
LC2UOAs3ve1hYWuPJUuDPb/GDfsUYgFlw9QpIzUESVAO1fSyuKZCMFjoSOb7MpodVJUFT1BG
osLCzlXux+cf8AyBHl/L9yZ4LiUOwCjuximQy7zadNB+FreLCwtwuf5jLp90FvP3ttlZsUCMSVEcNFJ
qBzM3NQaCtBXrSx2FuUeQnwO7ko6Wf2Fhb1RmoKwNhYWssKwsLC1lgsLCwtCH//2Q
=='); background-size: contain; background-repeat: no-repeat;">
                        </div>
                    </div>
                @endforeach
            </div> {{-- /swiper-wrapper --}}

            <button id="download-btn"
                    class="absolute top-4 start-4 z-10 p-2 rounded-full bg-black/50 text-white cursor-pointer
                        hover:bg-black/80 transition shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12l-4.5 4.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
            </button>


            {{-- زر عرض الصورة بالحجم الكامل (Full Screen) --}}
            <button id="full-screen-btn" class="absolute hidden md:flex top-4 end-4 z-10 p-2 rounded-full bg-black/50 text-white cursor-pointer hover:bg-black/80 transition shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                </svg>
            </button>




            {{-- نقاط التنقل --}}
{{--            <div class="swiper-pagination"></div>--}}

        </div> {{-- /swiper-main --}}

        <div class="swiper swiper-thumbs mt-4 px-4 pb-4">
            <div class="swiper-wrapper">
                @foreach($images as $image)
                <div class="swiper-slide !w-[calc(100%/3 - 10px)] md:!w-[calc(100%/5 - 10px)] cursor-pointer opacity-60 rounded-lg overflow-hidden border-2 border-transparent transition duration-300 hover:opacity-100 swiper-thumb-item">
                    <img src="{{ asset($image->path) }}" alt="Thumbnail" class="w-full h-20 object-cover">
                </div>
                @endforeach
            </div>
        </div> {{-- /swiper-thumbs --}}

{{-- أزرار التنقل المخصصة --}}
<div id="custom-prev"
     class="absolute start-4 top-1/2 z-10 p-3 rounded-full bg-element-bg text-accent-yellow cursor-pointer 
            hover:bg-accent-yellow hover:text-white transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block border border-border">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
         class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
    </svg>
</div>

<div id="custom-next"
     class="absolute end-4 top-1/2 z-10 p-3 rounded-full bg-element-bg text-accent-yellow cursor-pointer 
            hover:bg-accent-yellow hover:text-white transition duration-300 transform -translate-y-1/2 shadow-lg hidden md:block border border-border">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
         class="w-6 h-6 {{ app()->getLocale() === 'ar' ? 'scale-x-[-1]' : '' }}">
        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
    </svg>
</div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {

                // ======================
                // 🔵 السلايدر الأساسي والثمبز
                // ======================
                const total = {{ count($images) }};
                const counter = document.getElementById("image-counter");

                const thumbsSwiper = new Swiper('.swiper-thumbs', {
                    slidesPerView: 5,
                    spaceBetween: 10,
                    watchSlidesProgress: true,
                });

                const mainSwiper = new Swiper('.swiper-main', {
                    loop: true,
                    thumbs: { swiper: thumbsSwiper },
                    navigation: {
                        nextEl: '#custom-next',
                        prevEl: '#custom-prev'
                    },
                    on: {
                        slideChange() {
                            const current = this.realIndex + 1;
                            counter.textContent = `${current} / ${total}`;
                        }
                    }
                });

                thumbsSwiper.on('click', () => {
                    const index = thumbsSwiper.clickedIndex;
                    if (index !== undefined) {
                        counter.textContent = `${index + 1} / ${total}`;
                    }
                });

                // ======================
                // 🟢 زر التحميل
                // ======================
                const downloadBtn = document.getElementById("download-btn");

                downloadBtn.addEventListener("click", () => {

                    const index = mainSwiper.realIndex;

                    const slides = document.querySelectorAll(
                        ".swiper-main .swiper-slide:not(.swiper-slide-duplicate)"
                    );

                    const realSlide = slides[index];

                    const imageUrl = realSlide.getAttribute("data-image");

                    const a = document.createElement("a");
                    a.href = imageUrl;
                    a.download = imageUrl.split("/").pop();
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                });

            });
        </script>

    </section>
