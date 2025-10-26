import { Heart, Award, Users, TrendingUp } from "lucide-react";

const stats = [
  { icon: Users, value: "50K+", label: "Happy Customers" },
  { icon: Award, value: "500+", label: "Partner Pharmacies" },
  { icon: TrendingUp, value: "100K+", label: "Orders Delivered" },
  { icon: Heart, value: "99%", label: "Customer Satisfaction" },
];

const About = () => {
  return (
    <section id="about" className="py-16 md:py-24">
      <div className="container mx-auto px-4">
        <div className="grid md:grid-cols-2 gap-12 items-center">
          <div className="space-y-6">
            <h2 className="text-3xl md:text-4xl font-bold">
              About{" "}
              <span className="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                MEDICO
              </span>
            </h2>
            <p className="text-lg text-muted-foreground">
              MEDICO is a comprehensive online medicine delivery platform designed to bridge the gap 
              between pharmacies and customers. We understand that accessing medicines promptly and 
              conveniently remains a challenge for many.
            </p>
            <p className="text-lg text-muted-foreground">
              Our platform provides a seamless connection between customers, pharmacies, and delivery 
              agents, ensuring timely access to essential medications. With secure authentication, 
              prescription verification by qualified pharmacists, and real-time tracking, we offer 
              a scalable and user-friendly solution.
            </p>
            <div className="flex flex-wrap gap-4">
              <div className="px-6 py-3 rounded-lg bg-primary/10 border border-primary/20">
                <span className="font-semibold text-primary">Secure & Verified</span>
              </div>
              <div className="px-6 py-3 rounded-lg bg-secondary/10 border border-secondary/20">
                <span className="font-semibold text-secondary">Licensed Pharmacies</span>
              </div>
              <div className="px-6 py-3 rounded-lg bg-accent/10 border border-accent/20">
                <span className="font-semibold text-accent">24/7 Support</span>
              </div>
            </div>
          </div>
          
          <div className="grid grid-cols-2 gap-6">
            {stats.map((stat, index) => (
              <div
                key={index}
                className="p-6 rounded-2xl bg-gradient-to-br from-primary/5 to-secondary/5 border border-border hover:border-primary/30 transition-all duration-300 hover:shadow-lg text-center"
              >
                <div className="w-12 h-12 mx-auto mb-4 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                  <stat.icon className="w-6 h-6 text-primary-foreground" />
                </div>
                <div className="text-3xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent mb-2">
                  {stat.value}
                </div>
                <div className="text-sm text-muted-foreground">{stat.label}</div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
};

export default About;
